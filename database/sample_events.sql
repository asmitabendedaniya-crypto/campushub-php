USE campushub_db;

SET @organizer_id = (SELECT user_id FROM users WHERE role = 'organizer' ORDER BY user_id LIMIT 1);

INSERT INTO events (event_title, event_description, event_date, event_time, venue, total_seats, organizer_id) VALUES
('Blood Donation Camp', 'Donate blood and help save lives. Refreshments are provided for all donors.', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:00:00', 'College Health Centre', 100, @organizer_id),
('AI and Machine Learning Workshop', 'Hands-on workshop introducing machine learning basics using Python. Bring your own laptop.', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '14:00:00', 'Computer Lab 2', 40, @organizer_id),
('Tech Fest 2026', 'Annual technology festival with a 24-hour hackathon, coding contests, and project exhibitions.', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '10:00:00', 'Main Auditorium', 150, @organizer_id),
('Inter-Department Sports Day', 'Athletics, cricket, and team sports competitions between all departments.', DATE_ADD(CURDATE(), INTERVAL 10 DAY), '08:00:00', 'College Sports Ground', 200, @organizer_id),
('Photography Walk and Exhibition', 'Capture the campus in a guided photo walk, followed by an exhibition of the best shots.', DATE_ADD(CURDATE(), INTERVAL 12 DAY), '09:30:00', 'Central Courtyard', 60, @organizer_id),
('Cultural Night', 'An evening of music, dance, and drama performances by students from every department.', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '18:00:00', 'Open Air Theatre', 300, @organizer_id),
('Career Guidance Seminar', 'Industry experts share practical tips on resumes, interviews, and career planning.', DATE_ADD(CURDATE(), INTERVAL 20 DAY), '11:00:00', 'Seminar Hall', 120, @organizer_id),
('Startup Pitch Day', 'Student teams pitch their startup ideas to a panel of mentors and entrepreneurs.', DATE_ADD(CURDATE(), INTERVAL 25 DAY), '15:00:00', 'Conference Hall', 80, @organizer_id);
