/**
 * Halper class
 */
export class Helper {
    /**
     * Build url string param based filter object and page properties
     *
     * @param {Number} page The page number
     * @param {Number} per_page Items per page
     * @param {Object} filter Filter object data
     */
    buildUrl(page = 1, per_page = 10, filter = {}) {
        return (new URLSearchParams(
            Object.fromEntries(
                Object.entries({ ...filter, ...{page, per_page} })
                    .map(([key, value]) => [key, String(value)])
            )
        )).toString();
    }
}
