/**
 * Simulated API client for ReplyFlow mock data.
 * Introduces realistic 400–800ms delays so loading skeletons and states are visible.
 */
export async function fakeApiFetch<T>(data: T, delayMs?: number): Promise<T> {
    const delay = delayMs ?? Math.floor(Math.random() * 400) + 400;
    return new Promise((resolve) => {
        setTimeout(() => {
            resolve(JSON.parse(JSON.stringify(data)));
        }, delay);
    });
}
