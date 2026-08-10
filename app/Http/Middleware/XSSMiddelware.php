<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class XSSMiddelware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    // You can list multiple routes here
    protected $except = [
        'send-approval',
        'savecustomconfiguration',
        'storemultiplebillingconfiguration',
        'storebillingconfiguration',
        'template.store',
        'update-client-status',
        'selectfields',
        'pousagepdf',
        'pousagemail',
        'sendinvoiceconfirm',
        'send_invoice_mail',
        'sendinvoiceproceed_monthwise',
        'mail/templates/store',
        'add_commercial',
        'getcommercialcontent',
        'audit_trial',
        'getauditlog',
        'getmodules',
        'audithistory',
        'exportAuditTrial',
        'filemanager/connector',
        'update-activity-pricing-staging-client-status',
        'ActivityPriceSave',
        'SubActivityPriceSave'
    ];


    public function handle(Request $request, Closure $next)
    {
        try {

            $userInput = !empty(@$request->all()) ? $request->all() : [];

            foreach ($this->except as $route) {
                if ($request->is($route)) {
                    return $next($request);
                }
            }

            if (!empty($userInput) &&  (!$request->has('draw') && !$request->has('start') && !$request->has('length'))) {

                array_walk_recursive($userInput, function (&$userInput) {
                    $userInput = strip_tags($userInput);
                });

                $request->merge($userInput);
                $userInput = array_map(function ($value) {
                    if (!is_array($value) && !empty($value)) {
                        $value = preg_replace('/(select|insert|update|delete|drop|truncate|union|create|alter|script|javascript|onload|onerror)/i', '', $value);
                        return str_replace(['<', '>', '$', ')', '('], '', $value);
                    } else if (is_array($value) && !empty($value)) {
                        $value = self::sanitize_recursive_with_loop($value);
                        return $value;
                    } else if ($value == null) {
                        // return null;
                    } else if ($value == "" || $value == '') {
                        return $value;
                    } else if ($value == "0") {
                        return "0";
                    } else if ($value == "false" || $value == "true") {
                        return $value;
                    }
                }, $userInput);

                $request->merge($userInput);
            }
            return $next($request);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return $next($request);
        }
    }

    public function sanitize_recursive_with_loop($value)
    {
        // Check if the value is an array
        if (is_array($value)) {
            foreach ($value as $key => $val) {
                // Recursively sanitize each element of the array
                $value[$key] = self::sanitize_recursive_with_loop($val);
            }
        } else {
            // Apply sanitization to the string or integer value
            $value = preg_replace('/(select|insert|update|delete|drop|truncate|union|create|alter|script|javascript|onload|onerror)/i', '', $value);
            $value = str_replace(['<', '>', '$', ')', '('], '', $value);
        }

        return $value;
    }
}
