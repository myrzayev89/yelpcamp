-- Düşərgələrin admin təsdiqi: istifadəçinin əlavə etdiyi / dəyişdiyi düşərgə "pending" olur,
-- admin təsdiqləyəndə "approved" (saytda görünür), rədd edəndə "rejected".
-- Admin paneldən əlavə edilən düşərgə dərhal "approved" yazılır.
SET NAMES utf8mb4;

ALTER TABLE campgrounds
    ADD COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending' AFTER phone,
    ADD KEY idx_status (status);

-- Mövcud düşərgələr artıq dərc olunmuş sayılır
UPDATE campgrounds SET status = 'approved';
