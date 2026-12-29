/**
 * Copies API validation errors into a Vue reactive errors object,
 * using only the first message for each field.
 *
 * @param {Object} target The reactive object to update.
 * @param {Object} errors The errors returned by the API.
 */
export function assignApiErrors(target, errors = {}) {
    Object.assign(target, Object.fromEntries(
        Object.entries(errors).map(([key, value]) => [key, Array.isArray(value) ? value[0] : value]),
    ));
}
