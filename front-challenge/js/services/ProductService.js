class ProductService {
    constructor(apiClient) {
        this.apiClient = apiClient;
    }

    async list() {
        return await this.apiClient.getAll();
    }

    async getById(id) {
        return await this.apiClient.getById(id);
    }

    async create(formData) {
        const payload = this._validateAndNormalize(formData);
        return await this.apiClient.create(payload);
    }

    async update(id, formData) {
        const payload = this._validateAndNormalize(formData);
        return await this.apiClient.update(id, payload);
    }

    async delete(id) {
        return await this.apiClient.delete(id);
    }

    _validateAndNormalize(formData) {
        const errors = [];

        const name = (formData.name || '').trim();
        if (!name) {
            errors.push('Name is required');
        }

        const price = parseFloat(formData.price);
        if (isNaN(price) || price < 0) {
            errors.push('Price must be a positive number');
        }

        if (errors.length > 0) {
            throw new Error(errors.join('. '));
        }

        return {
            name,
            description: (formData.description || '').trim(),
            price,
        };
    }
}