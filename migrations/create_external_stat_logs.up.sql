CREATE TABLE external_stat_logs
(
    `OccurredAt` DateTime,
    `FeedId` UInt16,
    `IsFinalize` BOOL DEFAULT FALSE,
    `ProviderId` UInt16,
    `Level` LowCardinality(String),
    `Type` LowCardinality(String),
    `Provider` LowCardinality(String),
    `Method` LowCardinality(String),
    `URL` String,
    `Params` String,
    `Headers` String,
    `Code` UInt16 DEFAULT 0,
    `Time` UInt16,
    `ResponseAt` DateTime,
    `ResponseHeaders` String,
    `Response` String
)
    ENGINE = MergeTree()
        PARTITION BY toYYYYMM(OccurredAt)
        ORDER BY (OccurredAt, FeedId, Level)
        TTL OccurredAt + toIntervalMonth(2);
