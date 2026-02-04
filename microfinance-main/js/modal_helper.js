// modal_helper.js
// Lightweight modal creator used by vendor UI. Inject this script before vendor_actions.js.

window.VendorModal = (function () {
    function createModalDom() {
        const overlay = document.createElement('div');
        overlay.className = 'vm-overlay';
        overlay.style = 'position:fixed;left:0;top:0;width:100%;height:100%;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:9999;';
        const dialog = document.createElement('div');
        dialog.className = 'vm-dialog';
        dialog.style = 'width:600px;max-width:95%;background:#fff;border-radius:6px;overflow:hidden;';
        overlay.appendChild(dialog);
        return { overlay, dialog };
    }

    function show(opts) {
        const { title = '', fields = [], onSubmit = null, onCancel = null, submitText = 'Done' } = opts || {};
        const { overlay, dialog } = createModalDom();

        // Header
        const header = document.createElement('div');
        header.style = 'padding:14px;border-bottom:1px solid #eee;font-weight:600;';
        header.textContent = title;
        dialog.appendChild(header);

        // Body (fields)
        const body = document.createElement('div');
        body.style = 'padding:14px;';
        fields.forEach(f => {
            const wrapper = document.createElement('div');
            wrapper.style = 'margin-bottom:8px;';
            const label = document.createElement('label');
            label.style = 'display:block;margin-bottom:4px;font-weight:500;';
            label.textContent = f.label || f.name;
            wrapper.appendChild(label);

            let input;
            if (f.type === 'textarea') {
                input = document.createElement('textarea');
                input.rows = 4;
            } else {
                input = document.createElement('input');
                input.type = f.type || 'text';
            }
            input.name = f.name;
            input.placeholder = f.placeholder || '';
            input.value = f.value || '';
            input.style = 'width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;';
            wrapper.appendChild(input);
            body.appendChild(wrapper);
        });
        dialog.appendChild(body);

        // Footer
        const footer = document.createElement('div');
        footer.style = 'padding:12px;border-top:1px solid #eee;text-align:right;';

        const cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.textContent = 'Cancel';
        cancelBtn.style = 'margin-right:8px;padding:8px 12px;border:1px solid #ccc;background:#fff;border-radius:4px;cursor:pointer;';
        cancelBtn.addEventListener('click', () => {
            document.body.removeChild(overlay);
            if (typeof onCancel === 'function') onCancel();
        });
        footer.appendChild(cancelBtn);

        const submitBtn = document.createElement('button');
        submitBtn.type = 'button';
        submitBtn.textContent = submitText || 'Done';
        submitBtn.style = 'padding:8px 12px;border:none;background:#2ca078;color:#fff;border-radius:4px;cursor:pointer;';
        submitBtn.addEventListener('click', () => {
            const data = {};
            fields.forEach((f, idx) => {
                const el = body.querySelectorAll('input,textarea')[idx];
                data[f.name] = el.value;
            });
            if (typeof onSubmit === 'function') {
                const r = onSubmit(data);
                if (r && typeof r.then === 'function') {
                    submitBtn.disabled = true;
                    r.finally(() => {
                        submitBtn.disabled = false;
                        // close overlay after promise resolution if desired by onSubmit
                        document.body.removeChild(overlay);
                    });
                } else {
                    document.body.removeChild(overlay);
                }
            } else {
                document.body.removeChild(overlay);
            }
        });
        footer.appendChild(submitBtn);

        dialog.appendChild(footer);
        document.body.appendChild(overlay);
    }

    return {
        show
    };
})();