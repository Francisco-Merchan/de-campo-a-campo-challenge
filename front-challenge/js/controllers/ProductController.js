
class ProductController {
    constructor(service) {
        this.service = service;

        this.tableBody = document.getElementById('products-table-body');
        this.form = document.getElementById('product-form');
        this.idInput = document.getElementById('product-id');
        this.nameInput = document.getElementById('product-name');
        this.descriptionInput = document.getElementById('product-description');
        this.priceInput = document.getElementById('product-price');
        this.formTitle = document.getElementById('form-title');
        this.cancelEditBtn = document.getElementById('cancel-edit-btn');
        this.loadingState = document.getElementById('loading-state');
    }

    async init() {
        this._registerEvents();
        await this.loadProducts();
    }

    _registerEvents() {
        this.form.addEventListener('submit', (e) => this._handleSubmit(e));
        this.cancelEditBtn.addEventListener('click', () => this._resetForm());
        this.tableBody.addEventListener('click', (e) => this._handleTableClick(e));
    }

    async loadProducts() {
        this._showLoading(true);
        try {
            const products = await this.service.list();
            this._renderTable(products);
        } catch (error) {
            showNotification(`Error loading products: ${error.message}`, 'error');
        } finally {
            this._showLoading(false);
        }
    }

    _renderTable(products) {
        this.tableBody.innerHTML = '';

        if (products.length === 0) {
            this.tableBody.innerHTML = `
                <tr><td colspan="5" class="empty-table">No products yet</td></tr>
            `;
            return;
        }

        products.forEach((product) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${this._escapeHtml(product.name)}</td>
                <td>${this._escapeHtml(product.description || '-')}</td>
                <td>${formatARS(product.price)}</td>
                <td>${formatUSD(product.price_usd)}</td>
                <td class="actions">
                    <button class="btn btn--edit" data-action="edit" data-id="${product.id}">Edit</button>
                    <button class="btn btn--delete" data-action="delete" data-id="${product.id}">Delete</button>
                </td>
            `;
            this.tableBody.appendChild(row);
        });
    }

    async _handleSubmit(event) {
        event.preventDefault();

        const formData = {
            name: this.nameInput.value,
            description: this.descriptionInput.value,
            price: this.priceInput.value,
        };

        const editingId = this.idInput.value;

        try {
            if (editingId) {
                await this.service.update(editingId, formData);
                showNotification('Product updated successfully', 'success');
            } else {
                await this.service.create(formData);
                showNotification('Product created successfully', 'success');
            }

            this._resetForm();
            await this.loadProducts();
        } catch (error) {
            showNotification(error.message, 'error');
        }
    }

    async _handleTableClick(event) {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const id = button.dataset.id;
        const action = button.dataset.action;

        if (action === 'edit') {
            await this._loadProductIntoForm(id);
        } else if (action === 'delete') {
            await this._confirmAndDelete(id);
        }
    }

    async _loadProductIntoForm(id) {
        try {
            const product = await this.service.getById(id);

            this.idInput.value = product.id;
            this.nameInput.value = product.name;
            this.descriptionInput.value = product.description || '';
            this.priceInput.value = product.price;

            this.formTitle.textContent = 'Edit product';
            this.cancelEditBtn.hidden = false;

            this.form.scrollIntoView({ behavior: 'smooth' });
        } catch (error) {
            showNotification(`Could not load the product: ${error.message}`, 'error');
        }
    }

    async _confirmAndDelete(id) {
        const confirmed = confirm('Are you sure you want to delete this product?');
        if (!confirmed) return;

        try {
            await this.service.delete(id);
            showNotification('Product deleted successfully', 'success');
            await this.loadProducts();
        } catch (error) {
            showNotification(`Error deleting product: ${error.message}`, 'error');
        }
    }

    _resetForm() {
        this.form.reset();
        this.idInput.value = '';
        this.formTitle.textContent = 'Add product';
        this.cancelEditBtn.hidden = true;
    }

    _showLoading(show) {
        this.loadingState.hidden = !show;
    }

    _escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
}