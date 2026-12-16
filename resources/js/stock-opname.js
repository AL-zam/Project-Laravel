function formatNumberId(value) {
    return new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(value);
}

function updateOpnameRow(row) {
    const input = row.querySelector('[data-physical-input]');
    const diffCell = row.querySelector('[data-diff-cell]');
    const statusCell = row.querySelector('[data-status-cell]');

    if (!input || !diffCell || !statusCell) {
        return;
    }

    const raw = input.value.trim();
    const systemQty = Number.parseFloat(row.dataset.systemQty || '0');

    if (raw === '') {
        diffCell.textContent = '-';
        statusCell.innerHTML = '<span class="tag">Belum Dicek</span>';
        return;
    }

    const physicalQty = Number.parseFloat(raw);
    if (Number.isNaN(physicalQty) || physicalQty < 0) {
        diffCell.textContent = '-';
        statusCell.innerHTML = '<span class="tag">Tidak Valid</span>';
        return;
    }

    const diff = Math.round((physicalQty - systemQty) * 100) / 100;
    const prefix = diff > 0 ? '+' : '';
    diffCell.textContent = `${prefix}${formatNumberId(diff)}`;

    let label = 'Sesuai';
    if (diff > 0) {
        label = 'Lebih';
    } else if (diff < 0) {
        label = 'Kurang';
    }

    statusCell.innerHTML = `<span class="tag">${label}</span>`;
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-opname-form]');
    if (!form) {
        return;
    }

    const rows = form.querySelectorAll('[data-opname-row]');
    rows.forEach((row) => {
        const input = row.querySelector('[data-physical-input]');
        if (!input) {
            return;
        }

        input.addEventListener('input', () => updateOpnameRow(row));
    });
});