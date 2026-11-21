# Test plan

| #   | Type  | Test     | Steps                                             | Expected                                                                         | Result |
| --- | ----- | -------- | ------------------------------------------------- | -------------------------------------------------------------------------------- | ------ | --------------------- |
| 1   | Happy | Register | Register `tester1`, valid email, 8+ char password | Redirect to login with "Account created"; DB row has bcrypt hash (starts `$2y$`) |        | ![TC1](docs/scr01.png) |

| 2 | Failure | Register - mismatch/short password | Password `abc`, confirm `xyz` | Client message shown; if JS disabled, server errors shown; no row inserted | | ![TC23](docs/scr23.png)

| 3 | Happy | Login | `admin` / `Admin@123` | Dashboard with stats | ![TC03](docs/scr03.png)|

| 4 | Failure | Login wrong password | `admin` / `wrong` | "Invalid username or password." and stays on login |![TC29](docs/scr29.png) |
| 5 | Failure | Protected route | Logged out, open `?r=members` | Redirected to login |![TC33](docs/scr33.png) |

| 6 | Happy | Add member | Members > Add member, valid data | Flash "Member added", appears in list |![TC4](docs/scr04.png) |
| 7 | Failure | Duplicate/invalid member | Reuse `aline@example.com`; phone `abc` | Errors for email and phone; nothing saved | ![TC22](docs/scr28.png)|

| 8 | Happy | Edit member | Edit a member's phone | List shows new phone | |![TC15](docs/scr15.png)
| 9 | Happy | Live search (API) | Type `gra` in the search box | Table narrows to Grace without page reload; Network tab shows JSON from `api/members` |![TC21](docs/scr21.png) |

| 10 | Failure | API unauthenticated | Logged out, open `?r=api/members` | HTTP 401 JSON `{"error":"Unauthorized"}` | |
| 11 | Happy | Add subscription | Choose member, Annual, valid dates, 300 | Appears in list with `active` pill | | !![TC6](docs/scr06.png)
| 12 | Failure | Bad subscription dates | End date before start date, amount `-5` | Client + server errors; nothing saved | |

| 13 | Failure | CSRF | In DevTools, delete the hidden `csrf` input of a form and submit | HTTP 419 "Invalid or missing CSRF token." | |
| 14 | Failure | Role check | Login as `staff1`; look for Delete buttons; POST to `members/delete` manually | No Delete buttons; direct POST returns 403 | |

| 15 | Happy | Admin delete | As admin delete a member | Confirm dialog, then member and their subscriptions removed | |![TC16](docs/scr16.png)
| 16 | Security | XSS | Add member named `<script>alert(1)</script>` | Shown as plain text, no alert (list and live search) | ![TC16](docs/scr16.png)|

| 17 | Happy | Trainers CRUD | Add, edit, delete a trainer | Each action succeeds with flash message | | ![TC9](docs/scr09.png)

| 18 | Happy | Admin user management | As admin open Users, change `staff1` role, then back | Role updates; own row has no controls | ![TC10](docs/scr10.png)|

## Test evidence (screenshots)

### TC1 - Register (happy path)

![TC1](docs/scr01.png)

### TC2 - Login as Admin (happy path)

![TC2](docs/scr002.png)

### TC3 - Protected dashboard(home page) (happy path)

![TC3](docs/scr03.png)

### TC4 - Add member (happy path)

![TC4](docs/scr04.png)

### TC5 - Add member result (happy path)

![TC5](docs/scr05.png)

### TC6- Add subscription (happy path)

![TC6](docs/scr06.png)

### TC7 - Added subscription result (happy path) 

![TC7](docs/scr07.png)

### TC8 - Add trainer(happy path)

![TC8](docs/scr08.png)

### TC9 - Added trainer result(happy path)

![TC9](docs/scr09.png)






### TC10 - admin user management (happy path)

![TC10](docs/scr10.png)

### TC11 - recording attendance (happy path)

![TC11](docs/scr11.png)

### TC12 - attendance recorded results (happy path)

![TC12](docs/scr12.png)

### TC13 - Attendance filtering by date (happy path)

![TC13](docs/scr13.png)

### TC14 - members search by name result (happy path)

![TC14](docs/scr14.png)

### TC15 - editing member (happy path)

![TC15](docs/scr15.png)

### TC16 - Admin deleting a member(java script display) (happy path) 

![TC16](docs/scr16.png)

### TC17 - Admin deleting a member result (happy path)
![TC17](docs/scr17.png.png)

### TC18 - Admin editing attendance(happy path)

![TC18](docs/scr18.png)

### TC19 - admin sign out login as staff(happy path)

![TC19](docs/scr19.png)

### TC20 - staff dashboard (happy)
![TC20](docs/scr20.png)

### TC21 - staff search member by name(happy path)

![TC21](docs/scr21.png)

### TC22 - staff adding subscription (happy path)

![TC22](docs/scr22.png)

### TC25 - staff adding subscription result(happy path)
![TC25](docs/scr25.png)


### TC26 - staff adding wrong data (failure path)

![TC26](docs/scr26.png)

### TC27 - staff adding existing member(failure path)

![TC27](docs/scr27.png)

### TC22 - staff adding existing record attendance(failure path)

![TC22](docs/scr28.png)

### TC31 - staff adding recording attendance and choose Future date (failure path)

![TC31](docs/scr31.png)

### TC30 - staff adding recording attendance and saves empty data (failure path)

![TC01](docs/scr30.png)


### TC23 - failed to create account (failure path)

![TC23](docs/scr23.png)

### TC22 - failed to login result (failure path)

![TC29](docs/scr29.png)


### TC32 - database password_hash and created time(happy path)

![TC32](docs/scr32.png)


## Attendance test cases

| #   | Type    | Test                       | Steps                                                         | Expected                                                    | Result | Evidence |
| --- | ------- | -------------------------- | ------------------------------------------------------------- | ----------------------------------------------------------- | ------ | -------- |
| A1  | Happy   | Record attendance          | Attendance > Record attendance, choose member, time 08:00     | Flash "Attendance recorded", row appears in the list        |        |![TC12](docs/scr12.png)|


| A2  | Failure | Duplicate record same day  | Record the same member and date again                         | Error "already has an attendance record"; nothing saved     |        | ![TC28](docs/scr28.png) |


| A3  | Failure | Check-out before check-in  | Check-in 10:00, check-out 09:00                               | Client and server error; nothing saved                      |        |![TC30](docs/scr30.png)|


| A4  | Failure | Future date                | Choose tomorrow's date (browser max or edit the HTML)         | Error "cannot be in the future"                             |        | ![TC31](docs/scr31.png) |

