document.addEventListener('DOMContentLoaded', function () {
    const form         = document.getElementById('borrowForm');
    const bookList     = document.getElementById('bookList');
    const addButton    = document.getElementById('addBook');
    const template     = document.getElementById('bookRowTemplate');
    const readerSelect = document.getElementById('readerSelect');
    const borrowDate   = document.getElementById('borrowDate');
    const dueDate      = document.getElementById('dueDate');

    if (!form || !bookList || !addButton || !template) return;
    let index = parseInt(form.dataset.oldItemsCount) || 1;

    function initSelect2(element) {
        if (typeof $ === 'undefined' || !$.fn.select2) return;
        $(element).select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: element.id === 'readerSelect'
                ? '-- Tìm độc giả theo tên / mã / SĐT --'
                : '-- Tìm sách theo tên --',
            language: {
                noResults: () => 'Không tìm thấy kết quả',
                searching: () => 'Đang tìm...',
            }
        });
    }
    initSelect2(readerSelect);
    bookList.querySelectorAll('.book-select').forEach(initSelect2);

    function updateReaderInfo() {
        const opt = readerSelect.selectedOptions[0];
        const panel = document.getElementById('readerInfo');
        if (!opt || !opt.value) {
            panel.classList.add('d-none');
            return;
        }
        document.getElementById('infoCode').textContent  = opt.dataset.code  || '—';
        document.getElementById('infoPhone').textContent = opt.dataset.phone || 'Chưa có SĐT';
        document.getElementById('infoEmail').textContent = opt.dataset.email || 'Chưa có email';
        panel.classList.remove('d-none');
    }
    readerSelect.addEventListener('change', updateReaderInfo);
    updateReaderInfo();

    function autoCalcDueDate() {
        if (!borrowDate.value) return;
        const d = new Date(borrowDate.value);
        d.setDate(d.getDate() + 14);
        dueDate.value = d.toISOString().slice(0, 10);
        const todayStr = new Date(new Date().getTime() - new Date().getTimezoneOffset() * 60000)
            .toISOString().slice(0, 10);
        dueDate.min = todayStr > borrowDate.value ? todayStr : borrowDate.value;
    }
    borrowDate.addEventListener('change', autoCalcDueDate);

    function syncRow(select) {
        const row = select.closest('.book-row');
        const opt = select.selectedOptions[0];
        const stock    = opt?.dataset.stock    || '';
        const cover    = opt?.dataset.cover    || '';
        const author   = opt?.dataset.author   || '';
        const category = opt?.dataset.category || '';
        const img = row.querySelector('.book-cover');
        const placeholder = row.querySelector('.book-cover-placeholder');
        if (cover) {
            img.onerror = function () {
            this.classList.add('d-none');
            placeholder.classList.remove('d-none');
        };
        img.onload = function () {
        this.classList.remove('d-none');
        placeholder.classList.add('d-none');
         };
        img.src = cover;
        } else {
            img.onerror = null;
            img.onload = null;
            img.removeAttribute('src');
            img.classList.add('d-none');
            placeholder.classList.remove('d-none');
        }
        const meta = row.querySelector('.book-meta');
        if (author || category) {
            meta.textContent = [author, category].filter(Boolean).join(' • ');
            meta.classList.remove('d-none');
        } else {
            meta.classList.add('d-none');
        }
        const stockInfo = row.querySelector('.stock-info');
        stockInfo.textContent = stock !== '' ? `Tồn kho: ${stock}` : '';
        const qty = row.querySelector('.quantity-input');
        if (stock !== '') {
            qty.max = stock;
            if (parseInt(qty.value) > parseInt(stock)) qty.value = stock;
        } else {
            qty.removeAttribute('max');
        }
        updateDuplicateState();
        updateTotals();
    }

    function updateDuplicateState() {
        const selected = new Set();
        bookList.querySelectorAll('.book-select').forEach(s => {
            if (s.value) selected.add(s.value);
        });
        bookList.querySelectorAll('.book-select').forEach(s => {
            const currentVal = s.value;
            Array.from(s.options).forEach(opt => {
                if (opt.value && opt.value !== currentVal && selected.has(opt.value)) {
                    opt.disabled = true;
                } else {
                    opt.disabled = false;
                }
            });
            if (typeof $ !== 'undefined' && $.fn.select2) {
                $(s).trigger('change.select2');
            }
        });
    }

    function updateTotals() {
        let rows = 0;
        let qty = 0;
        bookList.querySelectorAll('.book-row').forEach(row => {
            const sel = row.querySelector('.book-select');
            const q = row.querySelector('.quantity-input');
            if (sel.value) rows++;
            qty += parseInt(q.value) || 0;
        });
        const totalRows = document.getElementById('totalRows');
        const totalBooks = document.getElementById('totalBooks');
        const totalQty = document.getElementById('totalQty');
        if (totalRows) totalRows.textContent = rows;
        if (totalBooks) totalBooks.textContent = rows;
        if (totalQty) totalQty.textContent = qty;
    }
    addButton.addEventListener('click', function () {
        const html = template.innerHTML.replaceAll('__INDEX__', index);
        bookList.insertAdjacentHTML('beforeend', html);
        const newRow = bookList.lastElementChild;
        const newSelect = newRow.querySelector('.book-select');
        initSelect2(newSelect);
        newSelect.addEventListener('change', () => syncRow(newSelect));
        index++;
        updateTotals();
    });
    bookList.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-book');
        if (!btn) return;
        const rows = bookList.querySelectorAll('.book-row');
        if (rows.length > 1) {
            btn.closest('.book-row').remove();
            updateDuplicateState();
            updateTotals();
        } else {
            alert('Phiếu mượn phải có ít nhất một cuốn sách.');
        }
    });
    bookList.addEventListener('click', function (e) {
        if (e.target.closest('.btn-plus')) {
            const input = e.target.closest('.input-group').querySelector('.quantity-input');
            const max = parseInt(input.max) || Infinity;
            if (parseInt(input.value) < max) input.value = parseInt(input.value) + 1;
            updateTotals();
        }
        if (e.target.closest('.btn-minus')) {
            const input = e.target.closest('.input-group').querySelector('.quantity-input');
            if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
            updateTotals();
        }
    });
    bookList.addEventListener('input', function (e) {
        if (e.target.classList.contains('quantity-input')) {
            updateTotals();
        }
    });
    bookList.addEventListener('change', function (e) {
        if (e.target.classList.contains('book-select')) {
            syncRow(e.target);
        }
    });
    bookList.querySelectorAll('.book-select').forEach(sel => {
        if (sel.value) syncRow(sel);
    });
    updateDuplicateState();
    updateTotals();
});