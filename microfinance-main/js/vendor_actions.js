// vendor_actions.js
// Hooks Add Vendor and Add Rating buttons to use VendorModal and call api/vendor.php.
// Load this after modal_helper.js and after vendor list HTML is rendered.

document.addEventListener('DOMContentLoaded', function () {
    // Wire Add Vendor button(s)
    document.querySelectorAll('[data-vendor-action="add-vendor"]').forEach(btn => {
        btn.addEventListener('click', function () {
            VendorModal.show({
                title: 'Add Vendor',
                submitText: 'Create Vendor',
                fields: [
                    { name: 'name', label: 'Vendor Name', placeholder: 'Vendor Name' },
                    { name: 'email', label: 'Email', placeholder: 'vendor@example.com' },
                    { name: 'tin', label: 'TIN', placeholder: 'Tax Identification Number' },
                    { name: 'phone', label: 'Phone' },
                    { name: 'address', label: 'Address', type: 'textarea' }
                ],
                onSubmit: function (data) {
                    return fetch('/microfinance-main/api/vendor.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(Object.assign({ action: 'create' }, data))
                    })
                    .then(r => r.json())
                    .then(resp => {
                        if (resp.success) {
                            Swal.fire({ icon: 'success', title: 'Vendor created' });
                            setTimeout(() => window.location.reload(), 600);
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: resp.message || 'Failed' });
                        }
                    })
                    .catch(err => {
                        Swal.fire({ icon: 'error', title: 'Server error', text: err.message || '' });
                    });
                }
            });
        });
    });

    // Add Rating button (table-row has data-vendor-id)
    document.body.addEventListener('click', function (e) {
        const target = e.target.closest('[data-vendor-action="add-rating"]');
        if (!target) return;
        const vendorRow = target.closest('.table-row');
        const vendorId = vendorRow && vendorRow.dataset.vendorId ? vendorRow.dataset.vendorId : null;
        const vendorName = vendorRow && vendorRow.querySelector('.client-name') ? vendorRow.querySelector('.client-name').textContent : 'Vendor';

        VendorModal.show({
            title: 'Add Rating — ' + vendorName,
            submitText: 'Add Rating',
            fields: [
                { name: 'rating', label: 'Rating (1-5)', type: 'number', placeholder: '5', value: '5' },
                { name: 'comment', label: 'Comment', type: 'textarea', placeholder: '' }
            ],
            onSubmit: function (data) {
                if (!vendorId) {
                    Swal.fire({ icon: 'error', title: 'Vendor not identified' });
                    return;
                }
                data.vendor_id = vendorId;
                data.action = 'add-rating';
                return fetch('/microfinance-main/api/vendor.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                })
                .then(r => r.json())
                .then(resp => {
                    if (resp.success) {
                        Swal.fire({ icon: 'success', title: 'Rating added' });
                        setTimeout(() => window.location.reload(), 600);
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: resp.message });
                    }
                });
            }
        });
    });
});