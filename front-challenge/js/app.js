
document.addEventListener('DOMContentLoaded', () => {
    const apiClient = new ProductApiClient(CONFIG.API_BASE_URL);
    const service = new ProductService(apiClient);
    const controller = new ProductController(service);

    controller.init();
});