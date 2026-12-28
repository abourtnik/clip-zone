export function InteractionSkeleton() {
    return (
        <li
            className={
                "list-group-item placeholder-glow d-flex align-items-center justify-content-between gap-2 w-100"
            }
        >
            <div
                className={"placeholder bg-secondary w-100"}
                style="height:40px"
            ></div>
        </li>
    );
}
