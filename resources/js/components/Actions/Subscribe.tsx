import { useState } from "preact/hooks";
import { useTranslation } from "react-i18next";
import { subscribe } from "@/api/clipzone";
import { useErrorMutation } from "@/hooks/useErrorMutation";
import { clsx } from "clsx";

type Props = {
    isSubscribed?: boolean;
    user: number;
    size?: string | null;
};

export function Subscribe({ isSubscribed = false, user, size = null }: Props) {
    const { isPending, mutate } = useErrorMutation({
        mutationKey: ["subscribe", user],
        mutationFn: () => subscribe(user),
        onSuccess: () => setSubscribed((v) => !v),
    });

    const { t } = useTranslation();

    const [subscribed, setSubscribed] = useState<boolean>(isSubscribed);

    return (
        <button
            onClick={() => mutate()}
            className={clsx("btn rounded-4 px-3", {
                "tw:btn-secondary": subscribed,
                "tw:btn-primary": !subscribed,
                ["btn-" + size]: size,
            })}
            disabled={isPending}
        >
            {isPending && (
                <span
                    className="spinner-border spinner-border-sm mr-2"
                    role="status"
                    aria-hidden="true"
                ></span>
            )}
            <span className={"text-sm"}>
                {subscribed ? t("Subscribed") : t("Subscribe")}
            </span>
        </button>
    );
}
