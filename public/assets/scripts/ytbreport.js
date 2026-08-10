$(document).ready(function () {

    const $fromYear = $('#export_from_year');
    const $toYear = $('#export_to_year');
    const $type = $('#sap_export_type');
    const $exportBtn = $('#sap_export_do');
    const YtbMaxDate = new Date();
    YtbMaxDate.setMonth(YtbMaxDate.getMonth() - 1);
    YtbMaxDate.setDate(1);

    /* --------- Helpers --------- */

    /**
     * Converts a Date object to a string in ISO format (YYYY-MM-DD).
     * @param {Date} d - the Date object to convert
     * @returns {string} the ISO formatted string
     */
    function toISO(d) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }

    /**
     * Calculate the number of months between two dates.
     * @param {Date} a - first date
     * @param {Date} b - second date
     * @returns {number} number of months between two dates
     */
    function monthsBetween(a, b) {
        return (b.getFullYear() - a.getFullYear()) * 12 + (b.getMonth() - a.getMonth());
    }

    /**
     * Clamp a date to be within the range [min, max].
     * If the date is before min, return min. If the date is after max, return max.
     * Otherwise, return the date itself.
     * @param {Date} d - the date to clamp
     * @param {Date} min - the minimum date
     * @param {Date} max - the maximum date
     * @returns {Date} the clamped date
     */
    function clampDate(d, min, max) {
        if (d < min) return new Date(min.getFullYear(), min.getMonth(), 1);
        if (d > max) return new Date(max.getFullYear(), max.getMonth(), 1);
        return new Date(d.getFullYear(), d.getMonth(), 1);
    }

    /* --------- UI reset function --------- */

    function resetExportUI() {
        $(".grdexp .exp-icn-docs").show();
        $(".grdexp .exp-icn-spinner").hide();
        $exportBtn.prop('disabled', false);
        $fromYear.prop('disabled', false);
        $toYear.prop('disabled', false);
        $type.prop('disabled', false);
    }

    /* --------- MonthPicker init --------- */

    function initMonthPickers() {
        // If you want a different min year, change this hardMin
        const hardMin = new Date(1950, 0, 1); // Jan 1950 
        const hardMax = new Date(YtbMaxDate.getFullYear(), YtbMaxDate.getMonth(), 1);

        const effectiveHardMax = new Date(Math.min(hardMax.getTime(), YtbMaxDate.getTime()));

        const MAX_MONTHS = 23;

        // FROM MonthPicker
        $fromYear.MonthPicker({
            MonthFormat: 'M-yy',
            Button: false,
            AltFormat: 'dd-mm-yy',
            AltField: '#export_from_year_formatted',
            MinMonth: hardMin,
            MaxMonth: effectiveHardMax,
            OnAfterChooseMonth: function (selectedDate) {
                const fromDate = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1);

                const maxToDate = new Date(fromDate);
                maxToDate.setMonth(maxToDate.getMonth() + MAX_MONTHS);

                const allowedMaxTo = maxToDate > effectiveHardMax
                    ? new Date(effectiveHardMax.getFullYear(), effectiveHardMax.getMonth(), 1)
                    : new Date(maxToDate.getFullYear(), maxToDate.getMonth(), 1);

                $toYear.MonthPicker('option', {
                    MinMonth: fromDate,
                    MaxMonth: allowedMaxTo
                });

                // If only one month is selectable (From === allowedMaxTo), disable To
                const onlyOneAvailableNow = monthsBetween(fromDate, allowedMaxTo) === 0;
                $toYear.prop('disabled', onlyOneAvailableNow);

                const toDate = $toYear.MonthPicker('GetSelectedDate');
                if (!toDate || monthsBetween(fromDate, toDate) < 0 || monthsBetween(fromDate, toDate) > MAX_MONTHS || toDate > allowedMaxTo) {
                    $toYear.MonthPicker({ SelectedMonth: allowedMaxTo });
                }

                $fromYear.change();
            }
        });

        // TO MonthPicker
        $toYear.MonthPicker({
            MonthFormat: 'M-yy',
            Button: false,
            AltFormat: 'dd-mm-yy',
            AltField: '#export_to_year_formatted',
            MinMonth: hardMin,
            MaxMonth: effectiveHardMax,
            OnAfterChooseMonth: function (selectedDate) {
                const fromDate = $fromYear.MonthPicker('GetSelectedDate');
                if (!fromDate) return;

                const toDate = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1);
                const diff = monthsBetween(fromDate, toDate);

                if (diff < 0 || diff > MAX_MONTHS) {
                    showtoast(`Please select a To date within ${MAX_MONTHS + 1} months of From date`, "now", "tdanger", 5000);

                    const maxToDate = new Date(fromDate);
                    maxToDate.setMonth(maxToDate.getMonth() + MAX_MONTHS);

                    const allowedMaxTo = maxToDate > effectiveHardMax
                        ? new Date(effectiveHardMax.getFullYear(), effectiveHardMax.getMonth(), 1)
                        : new Date(maxToDate.getFullYear(), maxToDate.getMonth(), 1);

                    $toYear.MonthPicker({ SelectedMonth: allowedMaxTo });
                }

                $toYear.change();
            }
        });

        let defaultFrom = null, defaultTo = null;
        (function computeDefaultsAnchorMaxYearPrevMonth() {
            const nowLocal = new Date();
            const prevMonth = new Date(nowLocal.getFullYear(), nowLocal.getMonth() - 1, 1);

            let candidate = clampDate(prevMonth, hardMin, effectiveHardMax);

            defaultFrom = new Date(candidate.getFullYear(), candidate.getMonth(), 1);
            defaultTo = new Date(candidate.getFullYear(), candidate.getMonth(), 1);
        })();

        if (!defaultFrom || !defaultTo) {
            const nowLocal = new Date();
            let candidate = new Date(nowLocal.getFullYear(), nowLocal.getMonth(), 1);
            candidate = clampDate(candidate, hardMin, effectiveHardMax);
            defaultFrom = new Date(candidate.getFullYear(), candidate.getMonth(), 1);
            defaultTo = new Date(candidate.getFullYear(), candidate.getMonth(), 1);
        }

        const maxToDateForDefault = new Date(defaultFrom);
        maxToDateForDefault.setMonth(maxToDateForDefault.getMonth() + MAX_MONTHS);

        const allowedMaxToForDefault = maxToDateForDefault > effectiveHardMax
            ? new Date(effectiveHardMax.getFullYear(), effectiveHardMax.getMonth(), 1)
            : new Date(maxToDateForDefault.getFullYear(), maxToDateForDefault.getMonth(), 1);

        $toYear.MonthPicker('option', {
            MinMonth: defaultFrom,
            MaxMonth: allowedMaxToForDefault
        });

        $fromYear.MonthPicker({ SelectedMonth: defaultFrom });
        $toYear.MonthPicker({ SelectedMonth: defaultTo });

        const onlyOneMonthAvailable = monthsBetween(defaultFrom, allowedMaxToForDefault) === 0;
        $toYear.prop('disabled', onlyOneMonthAvailable);

        $fromYear.prop('disabled', false);
    }
    initMonthPickers();
    /* --------- Fetch years and show modal --------- */


    $('#sap_export_btn').on('click', function () {
        initMonthPickers();
        $('.sap-export-modal').modal('show');
    });

    /* --------- Export button click handler --------- */

    $exportBtn.off('click').on('click', function () {
        const fromDateObj = $fromYear.MonthPicker('GetSelectedDate');
        const toDateObj = $toYear.MonthPicker('GetSelectedDate');
        const type = $type.val();

        if (!fromDateObj) {
            showtoast("Please select From date", "now", "tdanger", 5000);
            return;
        }
        if (!toDateObj) {
            showtoast("Please select To date", "now", "tdanger", 5000);
            return;
        }

        const fromFirst = new Date(fromDateObj.getFullYear(), fromDateObj.getMonth(), 1);
        const toLast = new Date(toDateObj.getFullYear(), toDateObj.getMonth() + 1, 0);

        const monthsDiff = monthsBetween(fromFirst, toLast);
        if (monthsDiff < 0) {
            showtoast("To date must be same or after From date", "now", "tdanger", 5000);
            return;
        }
        if (monthsDiff > 24) {
            showtoast("Maximum allowed range is 24 months", "now", "tdanger", 5000);
            return;
        }

        // disable all controls in modal and show spinner
        $exportBtn.prop('disabled', true);
        $fromYear.prop('disabled', true);
        $toYear.prop('disabled', true);
        $type.prop('disabled', true);
        $(".grdexp .exp-icn-docs").hide();
        $(".grdexp .exp-icn-spinner").show();

        // Prepare payload
        const formData = new FormData();
        formData.append('from_date', toISO(fromFirst));
        formData.append('to_date', toISO(toLast));
        formData.append('type', type);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        const xhr = new XMLHttpRequest();
        xhr.open('POST', base_url + 'ytbSapExportRange', true);
        xhr.responseType = 'blob';

        xhr.onload = function () {
            const contentType = xhr.getResponseHeader('Content-Type') || '';

            // handle JSON (validation / no records) responses
            if (contentType.indexOf('application/json') !== -1) {
                const reader = new FileReader();
                reader.onload = function () {
                    try {
                        const json = JSON.parse(reader.result);
                        if (json.message) {
                            showtoast(json.message, 'now', 'tdanger', 5000);
                        } else if (json.errors) {
                            const firstKey = Object.keys(json.errors)[0];
                            const msg = Array.isArray(json.errors[firstKey]) ? json.errors[firstKey][0] : json.errors[firstKey];
                            showtoast(msg || 'Validation failed', 'now', 'tdanger', 7000);
                        } else {
                            showtoast('No records found', 'now', 'tdanger', 5000);
                        }
                    } catch (e) {
                        showtoast('Unexpected response from server', 'now', 'tdanger', 5000);
                    } finally {
                        resetExportUI();
                    }
                };
                reader.readAsText(xhr.response);
                return;
            }

            if (xhr.status === 200) {
                const blob = new Blob([xhr.response], { type: contentType || 'application/octet-stream' });
                let fname = 'ytb_export.xlsx';
                const disposition = xhr.getResponseHeader('Content-Disposition');
                if (disposition && disposition.indexOf('filename=') !== -1) {
                    const match = disposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
                    if (match && match[1]) fname = match[1].replace(/['"]/g, '');
                }

                const downloadUrl = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = downloadUrl;
                a.download = fname;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(downloadUrl);
            } else {
                showtoast('Something Went Wrong', 'now', 'tdanger', 5000);
            }

            resetExportUI();
        };

        xhr.onerror = function () {
            showtoast('Network Error', 'now', 'tdanger', 5000);
            resetExportUI();
        };

        xhr.send(formData);
    });

    // Reset SAP export type to "all" when modal closes
    $('.sap-export-modal').on('hidden.bs.modal', function () {
        $('#sap_export_type').val('all').trigger('change');
    });

});
// document.ready end
