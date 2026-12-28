import { useEffect, useState } from "preact/hooks";
import Notification from "@/components/Notifications/Notification";
import { InfiniteData, useQueryClient } from "@tanstack/react-query";
import { getNotifications, readAllNotifications } from "@/api/clipzone";
import { Offcanvas } from "react-bootstrap";
import { Fragment } from "preact";
import { useCursorQuery, useErrorMutation } from "@/hooks";
import { NotificationType, Paginator } from "@/types";
import { produce } from "immer";
import { Button, ApiError, Loader } from "@/components/Commons";
import { useTranslation } from "react-i18next";

type Props = {
    count: number;
};

export function NotificationsList({ count }: Props) {
    const [open, setOpen] = useState<boolean>(false);
    const [unread, setUnread] = useState<number>(count);

    const { t } = useTranslation();

    const queryClient = useQueryClient();

    const {
        data: notifications,
        isLoading,
        isError,
        refetch,
        isFetchingNextPage,
        hasNextPage,
        error,
        ref,
    } = useCursorQuery({
        queryKey: ["notifications"],
        queryFn: ({ pageParam }) => getNotifications(pageParam),
        enabled: open,
        staleTime: Infinity,
    });

    const addNotification = async (notification: NotificationType) => {
        const bell = document.getElementById("bell");
        queryClient.setQueryData(
            ["notifications"],
            (
                oldData: InfiniteData<Paginator<NotificationType>> | undefined,
            ) => {
                if (!oldData) return undefined;
                return produce(oldData, (draft) => {
                    draft.pages[0].data.unshift(notification);
                });
            },
        );
        bell!.classList.add("fa-shake");
        setUnread((v) => v + 1);
        await new Audio("/sounds/notification.mp3").play();
        setTimeout(() => {
            bell!.classList.remove("fa-shake");
        }, 1000);
    };

    const { mutate: readAll, isPending } = useErrorMutation({
        mutationFn: () => readAllNotifications(),
        onSuccess: () => {
            setUnread(0);
            queryClient.setQueryData(
                ["notifications"],
                (
                    oldData:
                        InfiniteData<Paginator<NotificationType>> | undefined,
                ) => {
                    if (!oldData) return undefined;
                    return produce(oldData, (draft) => {
                        draft.pages.forEach((page) => {
                            page.data.forEach((n) => {
                                n.is_read = true;
                            });
                        });
                    });
                },
            );
        },
    });

    useEffect(() => {
        window.PRIVATE_CHANNEL.notification(addNotification);
    }, []);

    return (
        <>
            <button
                id="notifications_button"
                class="btn nav-link bg-transparent btn-sm d-flex align-items-center gap-2 position-relative"
                onClick={() => setOpen(true)}
            >
                <i id="bell" class="fa-solid fa-bell"></i>
                {unread > 0 && (
                    <span
                        className={
                            "position-absolute top-10 translate-middle badge rounded-pill bg-danger text-sm"
                        }
                        style="left: 90%"
                    >
                        {unread > 99 ? "99 +" : unread}
                    </span>
                )}
            </button>
            <Offcanvas
                show={open}
                onHide={() => setOpen(false)}
                placement="end"
                style={{ width: "350px" }}
            >
                <div className="offcanvas-header bg-light border d-flex justify-content-between align-items-center py-2 px-2">
                    <h6 className="offcanvas-title">
                        {t("Notifications")}{" "}
                        {unread > 0 && <span>({unread})</span>}
                    </h6>
                    <div className="d-flex gap-1 align-items-center">
                        {unread > 0 && (
                            <Button
                                type={"button"}
                                loading={isPending}
                                onClick={() => readAll()}
                                small={true}
                            >
                                <small>{t("Mark all as read")}</small>
                            </Button>
                        )}
                        <button
                            type="button"
                            className="btn-close tw:text-xs!"
                            data-bs-dismiss="offcanvas"
                            aria-label="Close"
                            onClick={() => setOpen(false)}
                        ></button>
                    </div>
                </div>
                <div className="offcanvas-body p-0">
                    {isLoading && (
                        <div
                            className={
                                "d-flex justify-content-center align-items-center h-100"
                            }
                        >
                            <Loader />
                        </div>
                    )}
                    {isError && (
                        <div className={"mt-3"}>
                            <ApiError refetch={refetch} error={error} />
                        </div>
                    )}
                    <div className={"h-100 overflow-auto"}>
                        {notifications &&
                            (notifications?.pages.flatMap((page) => page.data)
                                .length > 0 ? (
                                <ul className="list-group list-group-flush">
                                    {notifications.pages.map((group, i) => (
                                        <Fragment key={i}>
                                            {group.data.map((notification) => (
                                                <Notification
                                                    key={notification.id}
                                                    notification={notification}
                                                    setUnread={setUnread}
                                                />
                                            ))}
                                        </Fragment>
                                    ))}
                                </ul>
                            ) : (
                                <div className="d-flex flex-column justify-content-center align-items-center p-5">
                                    <i className="fa-solid fa-bell-slash fa-2x"></i>
                                    <h5 className="mt-3 fs-6">
                                        {t("Your notifications live here")}
                                    </h5>
                                    <p className="text-muted text-center text-sm">
                                        {t(
                                            "Subscribe to your favorite channels to get notified about their latest videos",
                                        )}
                                    </p>
                                </div>
                            ))}
                        {isFetchingNextPage && (
                            <div
                                className={
                                    "d-flex justify-content-center align-items-center py-3"
                                }
                            >
                                <div
                                    class="spinner-border text-primary spinner-border-sm"
                                    role="status"
                                >
                                    <span class="visually-hidden">
                                        {t("Loading...")}
                                    </span>
                                </div>
                            </div>
                        )}
                        {hasNextPage && <span ref={ref}></span>}
                    </div>
                </div>
            </Offcanvas>
        </>
    );
}
