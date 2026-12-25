export type Option<T = string | number> = { value: T; label: string };

export type MediaItem = {
    id: number;
    url: string;
    thumbUrl: string;
    alt: string;
    width: number;
    height: number;
    size: number;
    createdAt: string | null;
    canEdit: boolean;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

/** Ligne de la liste des défis (Admin\ChallengeController::row). */
export type ChallengeRow = {
    id: number;
    title: string;
    slug: string;
    type: string;
    technology: string;
    mechanism: string;
    level: string;
    isPublished: boolean;
    played: number;
    successRate: number | null;
    openReports: number;
};
