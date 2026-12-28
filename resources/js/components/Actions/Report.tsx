import { Modal } from "react-bootstrap";
import { useState } from "preact/hooks";
import { ReportReason, ReportData, ReportDataSchema } from "@/types";
import { useErrorMutation } from "@/hooks";
import { report } from "@/api/clipzone";
import { Button } from "@/components/Commons";
import { Fragment } from "preact";
import { useTranslation } from "react-i18next";
import { enumToArray } from "@/functions/string";
import type { TargetedEvent } from "preact";

type Props = {
    buttonClass: string;
    reportedClass: string;
    type: string;
    id: string | number;
};

export function Report({ buttonClass, reportedClass, type, id }: Props) {
    const [open, setOpen] = useState<boolean>(false);
    const [count, setCount] = useState<number>(0);
    const [reported, setReported] = useState<boolean>(false);

    const { mutate, isPending } = useErrorMutation({
        mutationFn: (data: ReportData) => report(data),
        mutationKey: ["report", type, id],
        onSuccess: () => {
            setReported(true);
        },
    });

    const { t } = useTranslation();

    const handleSubmit = (event: TargetedEvent<HTMLFormElement>) => {
        event.preventDefault();
        const formData = new FormData(event.target as HTMLFormElement);
        const data = Object.fromEntries(formData.entries());

        mutate(ReportDataSchema.parse(data));
    };

    return (
        <>
            {!reported && (
                <button
                    className={buttonClass + " d-flex gap-2 items-center"}
                    onClick={() => setOpen(true)}
                >
                    <i class="fa-regular fa-flag"></i>
                    <span>{t("Report")}</span>
                </button>
            )}
            {reported && (
                <div class={reportedClass}>
                    <i class="fa-regular fa-flag"></i>
                    <span>{t("Reported a few seconds ago")}</span>
                </div>
            )}
            <Modal
                size={"lg"}
                show={open}
                onHide={() => setOpen(false)}
                animation={true}
            >
                <Modal.Header closeButton>
                    <h5 className="modal-title">
                        {t("Report {type}", { type: t(type) })}
                    </h5>
                </Modal.Header>
                <Modal.Body className="ms-3 mt-2">
                    {reported && (
                        <div
                            className={
                                "d-flex flex-column justify-content-center align-items-center gap-4"
                            }
                        >
                            <img
                                className="img-fluid w-50"
                                src="/images/reports/ok.jpg"
                                alt="Report success"
                            />
                            <h3>{t("Thanks for reporting")}</h3>
                            <p className="text-muted">
                                {t(
                                    "If we find this content to be in violation of our Community Guidelines, we will remove it.",
                                )}
                            </p>
                        </div>
                    )}
                    {!reported && (
                        <form onSubmit={handleSubmit} id="report-form">
                            {enumToArray(ReportReason).map(
                                ({ value, label }) => (
                                    <div className="form-check mb-3">
                                        <input
                                            className="form-check-input"
                                            type="radio"
                                            name="reason"
                                            id={"reason-" + value}
                                            value={value}
                                            required
                                        />
                                        <label
                                            className="form-check-label"
                                            htmlFor={"reason-" + value}
                                        >
                                            {t(label)}
                                        </label>
                                    </div>
                                ),
                            )}
                            <hr />
                            <div className="mb-3">
                                <label htmlFor="comment" className="form-label">
                                    {t("Provide additional details")}
                                </label>
                                <textarea
                                    className="form-control"
                                    id="comment"
                                    rows={3}
                                    name="comment"
                                    onChange={(
                                        e: TargetedEvent<HTMLTextAreaElement>,
                                    ) => setCount(e.currentTarget.value.length)}
                                    maxLength={5000}
                                ></textarea>
                                <div class="form-text">{count} / 5000</div>
                            </div>
                            <input type="hidden" name="id" value={id} />
                            <input
                                type="hidden"
                                name="type"
                                value={
                                    "App\\Models\\" +
                                    type.charAt(0).toUpperCase() +
                                    type.slice(1)
                                }
                            />
                            <div className="text-muted text-sm mt-3">
                                <span className={"mb-0"}>
                                    {t(
                                        "Reported videos, comments and users are reviewed by staff 24 hours a day, 7 days a week to determine whether they violate Community Guidelines.You can follow the progress of your reports from your account",
                                    )}
                                </span>
                                <span> : </span>
                                <a
                                    target="_blank"
                                    className="text-decoration-none"
                                    href="/profile/reports"
                                >
                                    {t("See my reports")}
                                </a>
                            </div>
                        </form>
                    )}
                </Modal.Body>
                <Modal.Footer>
                    {!reported && (
                        <Fragment>
                            <button
                                type="button"
                                className="btn btn-secondary"
                                onClick={() => setOpen(false)}
                            >
                                {t("Cancel")}
                            </button>
                            <Button
                                small={false}
                                form={"report-form"}
                                type="submit"
                                loading={isPending}
                                color={"primary"}
                            >
                                {t("Report")}
                            </Button>
                        </Fragment>
                    )}
                    {reported && (
                        <button
                            type="button"
                            className="btn btn-secondary"
                            onClick={() => setOpen(false)}
                        >
                            {t("Close")}
                        </button>
                    )}
                </Modal.Footer>
            </Modal>
        </>
    );
}
