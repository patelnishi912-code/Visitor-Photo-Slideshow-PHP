# Test Plan — update statuses after you run tests

| ID | Test | Expected result | Status |
|---|---|---|---|
| 1 | Import database.sql | Tables created in visitor_slideshow | Not run |
| 2 | Create first admin | Admin account created | Not run |
| 3 | Reopen setup_admin.php | Setup locked because admin exists | Not run |
| 4 | Enter visitor name/email | Gallery opens | Not run |
| 5 | Re-enter same email | Existing gallery opens | Not run |
| 6 | Upload valid JPG/PNG/WEBP | Photo stored as pending | Not run |
| 7 | Upload renamed text file | Server rejects it | Not run |
| 8 | Upload file over 5 MB | Server rejects it | Not run |
| 9 | Upload over 10 photos | Server rejects batch | Not run |
| 10 | Upload without consent | Submission blocked | Not run |
| 11 | Approve consented photo | Photo becomes approved | Not run |
| 12 | Approve photo without consent | Photo cannot become public | Not run |
| 13 | Open TV slideshow | Only approved, consented photos appear | Not run |
| 14 | Approve while TV page open | New photo appears after polling | Not run |
| 15 | Reject/delete a photo | It disappears from public slideshow | Not run |
| 16 | Change display interval | Rotation uses selected duration after reload | Not run |

Capture screenshots of visitor flow, upload preview, admin moderation, database tables and TV display. Do not mark tests passed until actually run.
