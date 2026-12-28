import { useInfiniteQuery } from "@tanstack/react-query";
import { useInView } from "react-intersection-observer";
import { getComments } from "@/api/clipzone";
import { useEffect, useState } from "preact/hooks";
import { Fragment } from "preact";
import { CommentSkeleton } from "@/components/Skeletons/CommentSkeleton";
import { CommentsSort } from "@/types";
import Comment from "@/components/Comments/Comment";
import { useTranslation } from "react-i18next";
import { AddComment } from "@/components/Comments/Actions";
import { ApiError } from "@/components/Commons";

type Props = {
    video: string;
    defaultSort: CommentsSort;
};

export function CommentsList({ video, defaultSort }: Props) {
    const { t } = useTranslation();

    const { ref, inView } = useInView();

    const [sort, setSort] = useState<CommentsSort>(defaultSort);

    const {
        data: comments,
        isLoading,
        isError,
        error,
        refetch,
        isFetching,
        fetchNextPage,
        hasNextPage,
    } = useInfiniteQuery({
        queryKey: ["comments", video, sort],
        queryFn: ({ pageParam }) => getComments(video, pageParam, sort),
        initialPageParam: 1,
        gcTime: 0,
        getNextPageParam: (lastPage, allPages, lastPageParam) => {
            if (
                lastPage.meta.current_page * lastPage.meta.per_page >
                lastPage.meta.to
            ) {
                return undefined;
            }
            return lastPageParam + 1;
        },
    });

    useEffect(() => {
        if (inView && !isFetching && !isError) {
            fetchNextPage();
        }
    }, [inView]);

    const activeButton = (type: CommentsSort) =>
        sort === type ? "primary " : "outline-primary ";

    return (
        <div className="mb-4">
            <div className="mb-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
                {isLoading ? (
                    <div>{t("Loading ...")}</div>
                ) : (
                    <div>
                        {t("Comments", {
                            count: comments && comments.pages[0].count,
                        })}
                    </div>
                )}
                <div className={"d-flex gap-2 align-items-center flex-wrap"}>
                    <button
                        onClick={() => setSort("top")}
                        className={"btn btn-" + activeButton("top") + "btn-sm"}
                    >
                        {t("Top Comments")}
                    </button>
                    <button
                        onClick={() => setSort("newest")}
                        className={
                            "btn btn-" + activeButton("newest") + "btn-sm"
                        }
                    >
                        {t("Newest first")}
                    </button>
                </div>
            </div>
            <AddComment video_id={video} />
            {isError && <ApiError refetch={refetch} error={error} />}
            <div>
                {comments && (
                    <>
                        {comments.pages.map((group, i) => (
                            <Fragment key={i}>
                                {group.data.map((comment) => (
                                    <Comment
                                        key={comment.id}
                                        comment={comment}
                                    />
                                ))}
                            </Fragment>
                        ))}
                    </>
                )}
                {(isFetching || isLoading) &&
                    [...Array(4).keys()].map((i) => (
                        <CommentSkeleton key={i} />
                    ))}
                {hasNextPage && <span ref={ref}></span>}
            </div>
        </div>
    );
}
