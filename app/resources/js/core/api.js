/**
 * This object handles API requests.
 */
export class Api {
    constructor() {
        this.pendingRequests = 0;
    }

    /**
     * @description Create a Headers object.
     * @param {Object} request The request data.
     * @returns {Object}
     */
    getHeaders(request) {
        let headers = [['Accept', 'application/json']];
        let token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        if (['POST', 'PUT'].includes(request.method) && !(request.data instanceof FormData)) {
            headers.push(['Content-Type', 'application/json']);
        }

        if (token) {
            headers.push(['X-CSRF-TOKEN', token]);
        }

        return headers.concat(typeof request.headers === 'object' ? request.headers : []);
    }

    /**
     * @description Returns de body data based on request data.
     * @param {Object} request The request data.
     * @returns {undefined|FormData|String}
     */
    getBody(request) {
        return request.method.toUpperCase() === 'GET'
            ? undefined
            : (request.data instanceof FormData ? request.data : JSON.stringify(request.data));
    }

    /**
     * @description Create a request.
     * @param {Object} request The request data.
     * @returns {Promise<Response>} The response body.
     */
    async request(request = {}) {
        this.pendingRequests += 1;
        window.dispatchEvent(new CustomEvent('api:loading', { detail: true }));

        try {
            const response = await fetch(request.url, {
                method: request.method.toUpperCase(),
                body: this.getBody(request),
                headers: this.getHeaders(request),
                credentials: 'same-origin',
            });
            const json = await response.json().catch(() => ({}));

            return { ...json, responseStatus: response.status };
        } finally {
            this.pendingRequests -= 1;
            window.dispatchEvent(new CustomEvent('api:loading', { detail: this.pendingRequests > 0 }));
        }
    }
}
