import { ComponentType, createElement } from "react";
import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import r2wc from "@r2wc/react-to-web-component";

export const queryClient = new QueryClient({
    defaultOptions: {
        queries: {
            refetchOnWindowFocus: false,
            retry: false,
        },
    },
});

export function withQuery<P extends object>(Component: ComponentType<P>) {
    return function WithQuery(props: P) {
        return createElement(
            QueryClientProvider,
            { client: queryClient },
            createElement(Component, props),
        );
    };
}

type PropType<P> = Partial<
    Record<
        Exclude<Extract<keyof P, string>, "container">,
        "string" | "number" | "boolean" | "json" | "function" | "method"
    >
>;

export function register<P extends object>(
    Component: ComponentType<P>,
    tag: string,
    props: PropType<P> = {},
) {
    customElements.define(tag, r2wc(Component, { props }));
}

export function registerWithQuery<P extends object>(
    Component: ComponentType<P>,
    tag: string,
    props: PropType<P> = {},
) {
    register(withQuery(Component), tag, props);
}
