CREATE TABLE IF NOT EXISTS order_events (
 stream_id uuid NOT NULL,
 version integer NOT NULL CHECK (version > 0),
 event_type text NOT NULL,
 payload jsonb NOT NULL,
 occurred_at timestamptz NOT NULL DEFAULT now(),
 PRIMARY KEY (stream_id, version)
);
CREATE TABLE IF NOT EXISTS order_read_model (
 id uuid PRIMARY KEY,
 customer text NOT NULL,
 status text NOT NULL,
 version integer NOT NULL
);
