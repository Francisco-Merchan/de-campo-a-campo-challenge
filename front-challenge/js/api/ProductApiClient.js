class ProductApiClient {
    constructor(baseUrl) {
        this.baseUrl = baseUrl;
    }

    async getAll() {
        const response = await fetch(this.baseUrl);
        return this._handleResponse(response);
    }

    async getById(id) {
        const response = await fetch(`${this.baseUrl}/${id}`);
        return this._handleResponse(response);
    }

    async create(payload) {
        const response = await fetch(this.baseUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        return this._handleResponse(response);
    }

    async update(id, payload) {
        const response = await fetch(`${this.baseUrl}/${id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        return this._handleResponse(response);
    }

    async delete(id) {
        const response = await fetch(`${this.baseUrl}/${id}`, {
            method: 'DELETE',
        });
        return this._handleResponse(response);
    }

    async _handleResponse(response) {
        let data;
        try {
            data = await response.json();
        } catch (e) {
            throw new Error('The server response is not valid JSON');
        }

        if (!response.ok) {
            const message = data?.error || `HTTP error ${response.status}`;
            throw new Error(message);
        }
        return data;
    }
}