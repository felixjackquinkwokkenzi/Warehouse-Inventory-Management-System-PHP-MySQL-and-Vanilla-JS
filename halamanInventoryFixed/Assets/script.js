document.addEventListener('DOMContentLoaded', () => {
    filterItems();
    document.getElementById('search').addEventListener('input', filterItems);
});

function showAddItemModal() {
    const modal = document.getElementById('addItemModal');
    modal.style.display = 'block';
}

function showEditItemModal(id, itemName, category, stock, price) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_item_name').value = itemName;
    document.getElementById('edit_category').value = category;
    document.getElementById('edit_stock').value = stock;
    document.getElementById('edit_price').value = price;

    document.getElementById('editItemModal').style.display = 'block';
}

function closeEditItemModal() {
    document.getElementById('editItemModal').style.display = 'none';
}

function closeAddItemModal() {
    const modal = document.getElementById('addItemModal');
    modal.style.display = 'none';
}

window.onclick = function(event) {
    const addItemModal = document.getElementById('addItemModal');
    const editItemModal = document.getElementById('editItemModal');

    if (event.target === addItemModal) {
        addItemModal.style.display = 'none';
    } else if (event.target === editItemModal) {
        editItemModal.style.display = 'none';
    }
};

function filterItems() {
    const searchInput = document.getElementById('search').value.toLowerCase();
    const rows = document.querySelectorAll('#inventory-list tr');
    let hasVisibleItems = false;

    rows.forEach(row => {
        const itemName = row.querySelector('td:first-child')?.textContent.toLowerCase();
        row.style.display = itemName?.includes(searchInput) ? '' : 'none';
        if (row.style.display === '') hasVisibleItems = true;
    });

    document.getElementById('no-items-row')?.remove();
    if (!hasVisibleItems) {
        const noItemsRow = document.createElement('tr');
        noItemsRow.id = 'no-items-row';
        noItemsRow.innerHTML = '<td colspan="5">No items found</td>';
        document.getElementById('inventory-list').appendChild(noItemsRow);
    }
}

function filterCategory() {
    const filter = document.getElementById('category-filter').value;
    const rows = document.querySelectorAll('#inventory-list tr');

    rows.forEach(row => {
        const category = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase();
        row.style.display = filter === 'all' || category === filter ? '' : 'none';
    });
}
