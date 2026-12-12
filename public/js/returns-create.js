document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('borrowingSelect');
    if (!select) return;
    const groups        = document.querySelectorAll('.borrowing-group');
    const emptyMessage  = document.getElementById('emptyMessage');
    const returnDate    = document.getElementById('returnDate');
    const summaryFooter = document.getElementById('summaryFooter');
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $(select).select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: '-- Tìm phiếu mượn theo mã / tên độc giả --',
            language: {
                noResults: () => 'Không tìm thấy phiếu mượn nào',
                searching: () => 'Đang tìm...',
            }
        });
        $(select).on('change', function () {
            handleChange();
        });
    }

    function handleChange() {
        updateBorrowingInfo();
        updateGroups();
    }

    function updateBorrowingInfo() {
        const opt = select.selectedOptions[0];
        const panel = document.getElementById('borrowingInfo');
        const overdueWarn = document.getElementById('overdueWarning');
        if (!opt || !opt.value) {
            panel.classList.add('d-none');
            return;
        }
        const infoReader = document.getElementById('infoReader');
        const infoBorrowDate = document.getElementById('infoBorrowDate');
        const infoDueDate = document.getElementById('infoDueDate');
        if (infoReader) {
            infoReader.textContent = `${opt.dataset.readerCode || ''} — ${opt.dataset.readerName || ''}`;
        }
        if (infoBorrowDate) infoBorrowDate.textContent = opt.dataset.borrowDateDisplay || '—';
        if (infoDueDate) infoDueDate.textContent = opt.dataset.dueDateDisplay || '—';
        if (opt.dataset.dueDateDisplay) {
            const parts = opt.dataset.dueDateDisplay.split('/');
            if (parts.length === 3) {
                const dueDate = new Date(parts[2], parts[1] - 1, parts[0]);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                if (dueDate < today) {
                    overdueWarn.classList.remove('d-none');
                } else {
                    overdueWarn.classList.add('d-none');
                }
            }
        }
        panel.classList.remove('d-none');
    }

    function updateGroups() {
        const selectedId = String(select.value || '');
        let hasGroup = false;
        groups.forEach(function (group) {
            const active = String(group.dataset.borrowing || '') === selectedId;
            group.style.display = active ? '' : 'none';
            group.querySelectorAll('input, select, button').forEach(function (el) {
                el.disabled = !active;
            });
            if (active) hasGroup = true;
        });
        if (emptyMessage) emptyMessage.style.display = hasGroup ? 'none' : '';
        if (summaryFooter) summaryFooter.style.display = hasGroup ? 'block' : 'none';
        const opt = select.selectedOptions[0];
        if (opt && opt.dataset.borrowDate) {
            returnDate.min = opt.dataset.borrowDate;
        } else {
            returnDate.removeAttribute('min');
        }
        updateTotals();
    }

    function updateTotals() {
        if (!select.value) return;
        const activeGroup = document.querySelector(
            `.borrowing-group[data-borrowing="${select.value}"]`
        );
        if (!activeGroup) return;
        let rows = 0;
        let qty = 0;
        activeGroup.querySelectorAll('.return-row').forEach(row => {
            const qtyInput = row.querySelector('.quantity-input');
            if (!qtyInput) return;
            const val = parseInt(qtyInput.value) || 0;
            if (val > 0) rows++;
            qty += val;
        });
        const totalBooks = document.getElementById('totalBooks');
        const totalQty = document.getElementById('totalQty');
        if (totalBooks) totalBooks.textContent = rows;
        if (totalQty) totalQty.textContent = qty;
    }
    select.addEventListener('change', handleChange);
    groups.forEach(group => {
        group.addEventListener('click', function (e) {
            if (e.target.closest('.btn-plus')) {
                const input = e.target.closest('.input-group').querySelector('.quantity-input');
                const max = parseInt(input.dataset.max) || Infinity;
                if (parseInt(input.value) < max) {
                    input.value = parseInt(input.value) + 1;
                    updateTotals();
                }
            }
            if (e.target.closest('.btn-minus')) {
                const input = e.target.closest('.input-group').querySelector('.quantity-input');
                // 👇 Cho phép giảm về 0
                if (parseInt(input.value) > 0) {
                    input.value = parseInt(input.value) - 1;
                    updateTotals();
                }
            }
        });
        group.addEventListener('input', function (e) {
            if (e.target.classList.contains('quantity-input')) {
                const val = parseInt(e.target.value) || 0;
                const max = parseInt(e.target.dataset.max) || Infinity;
                if (val > max) e.target.value = max;
                if (val < 0) e.target.value = 0;
                updateTotals();
            }
        });
    });

    updateBorrowingInfo();
    updateGroups();
});