import { useEffect } from "preact/hooks";
import { RefObject } from "preact";

export function useClickOutside(
    ref: RefObject<HTMLElement>,
    callback: () => void,
) {
    useEffect(() => {
        const clickCallback = (e: MouseEvent) => {
            if (
                ref.current &&
                e.target instanceof Node &&
                !ref.current.contains(e.target)
            ) {
                callback();
            }
        };
        document.addEventListener("click", clickCallback);
        return function cleanup() {
            document.removeEventListener("click", clickCallback);
        };
    }, [ref, callback]);
}
