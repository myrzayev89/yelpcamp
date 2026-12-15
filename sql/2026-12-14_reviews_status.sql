-- Rəylərin admin təsdiqi: yeni rəy "pending" (gözləyir) olur,
-- admin təsdiqləyəndə "approved" (dərc olunub), rədd edəndə "rejected".
SET NAMES utf8mb4;

ALTER TABLE reviews
    ADD COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending' AFTER body,
    ADD KEY idx_status (status);

-- Köhnə (nümunə) rəylər artıq dərc olunmuş sayılır
UPDATE reviews SET status = 'approved';
