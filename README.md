# Online Application and Registration Form

A beginner-friendly PHP mini project using HTML5, CSS3, JavaScript, jQuery and PHP.

## Features
- Personal, educational and additional information fields
- Client-side validation using JavaScript and jQuery
- Server-side validation using PHP
- POST form submission
- Escaped output using `htmlspecialchars()`
- Responsive layout and print option
- Password is checked but never displayed or stored

## Project files
- `index.php` — registration form
- `style.css` — page layout, colours and responsive design
- `script.js` — jQuery and JavaScript validation
- `process.php` — PHP validation and result page
- `README.md` — project instructions

## Run locally with XAMPP (Windows)
1. Install and open XAMPP.
2. Start **Apache** from the XAMPP Control Panel.
3. Copy the complete `online-registration` folder into `C:\\xampp\\htdocs\\`.
4. Open a browser and visit `http://localhost/online-registration/`.
5. Fill in the form and click **Submit Application**.
6. Confirm that the details appear on the result page. Try invalid values too.

Do not open `index.php` by double-clicking it. PHP must be served through Apache or another PHP server.

## Run locally with PHP's built-in server
If PHP is installed, open a terminal in this folder and run:
`php -S localhost:8000`
Then visit `http://localhost:8000`.

## Hosting
Upload the contents of this folder to the public web directory of a PHP 8+ hosting provider (often named `public_html`, `htdocs`, or `www`). Make sure `index.php` is in that directory. Then open the public URL supplied by the host and test the form.

A free hosting plan may have limits or change its terms. Check that the provider supports PHP 8+, HTTPS, and direct PHP file hosting before uploading. Do not upload passwords or private data. This demonstration does not save registrations in a database; it displays submitted details in the response page only.

## Important security note
This is an educational demonstration, not a production admissions system. A real registration system should use HTTPS, a database, CSRF protection, secure account creation, password hashing, rate limiting, and a privacy policy. Never collect real passwords unless authentication is actually implemented securely.
