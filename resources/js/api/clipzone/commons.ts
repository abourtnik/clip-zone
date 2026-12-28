import { jsonFetch } from "@/functions/api";

export async function input(
    endpoint: string,
    data: object,
): Promise<{ [key: string]: string }> {
    return jsonFetch(endpoint, "POST", data);
}
