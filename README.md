# Laravel Company Profile Website

## 1. Project Title

# Laravel Company Profile Website

A simple Company Profile Website developed using the **Laravel PHP Framework**. The project demonstrates the use of Laravel routing, controllers, Blade templating, reusable layouts, and the MVC (Model-View-Controller) architecture.

# 2. Introduction

## What is a Company Profile Website?

A **Company Profile Website** is a website that provides information about a company, organization, or business. It introduces the company to visitors and provides important information such as its background, services, and contact details.

A company profile website serves as the company's online presence. It allows customers and visitors to learn about the company without having to visit its physical location.

## Why Businesses Need a Company Profile Website

Businesses need a company profile website because having an online presence allows them to provide information to customers in an organized and professional way.

A company website can help businesses:

* Establish an online presence.
* Introduce their company to customers.
* Showcase their services.
* Provide important company information.
* Make contact information easily accessible.
* Build credibility and professionalism.
* Reach customers online.
* Provide information 24/7.

## Purpose of the Project

The purpose of this project is to create a functional **Company Profile Website using Laravel**.

The project demonstrates the basic concepts of Laravel development, including:

* MVC Architecture
* Laravel Routing
* Named Routes
* GET Requests
* Controllers
* Controller Methods
* Blade Templating
* Blade Layouts
* Blade Directives
* Reusable Components
* Laravel Folder Structure

The website consists of four main pages:

* Home
* About
* Services
* Contact

# 3. Objectives

The main objectives accomplished in this project are:

* Create a functional Company Profile Website using Laravel.
* Understand and apply the MVC architecture.
* Create Laravel routes using `Route::get()`.
* Use named routes for website navigation.
* Create a `CompanyController`.
* Create controller methods for each website page.
* Connect routes to controller methods.
* Create Blade views for the website pages.
* Use Blade layouts to avoid repeated code.
* Use `@extends`, `@section`, `@yield`, and `@include`.
* Create reusable navigation and footer sections.
* Organize the project using Laravel's folder structure.
* Understand the request flow from the browser to the Laravel application.
* Develop a maintainable and organized web application.

# 4. MVC Architecture

## What is MVC?

MVC stands for **Model-View-Controller**. It is a software architecture pattern that separates an application into three main parts.

### Model

The **Model** is responsible for handling application data and database-related operations.

It can be used to retrieve, create, update, and delete information from a database.

### View

The **View** is responsible for displaying the user interface.

In Laravel, views are commonly created using the **Blade templating engine**.

For this project, the views represent the different pages of the company website:

```text
home.blade.php
about.blade.php
services.blade.php
contact.blade.php
```

### Controller

The **Controller** handles requests and application logic.

The controller receives the request from the route and determines which view should be returned.

The controller used in this project is:

```text
CompanyController.php
```

## Why Laravel Uses MVC

Laravel uses MVC to keep application code organized and separated according to its responsibilities.

For example:

* Routes determine where requests should go.
* Controllers handle application logic.
* Views display information to users.
* Models handle application data.

This separation makes Laravel applications easier to understand, maintain, debug, and expand.

## Advantages of MVC

### 1. Separation of Concerns

Each part of the application has a specific responsibility.

### 2. Easier Maintenance

Developers can update one part of the application without unnecessarily changing other parts.

### 3. Code Reusability

Reusable layouts and components can be used across multiple pages.

### 4. Better Organization

Files are organized according to their purpose.

### 5. Easier Debugging

Errors are easier to identify because the application is separated into different parts.

### 6. Scalability

The architecture can support larger applications as new features are added.

### 7. Team Collaboration

Developers can work on different parts of the application more efficiently.

# Laravel Request Flow

The basic request flow of this project is:

```text
Browser
   │
   ▼
Route (web.php)
   │
   ▼
CompanyController
   │
   ▼
Blade View
   │
   ▼
HTML Response
   │
   ▼
Browser
```

# Architecture Diagram

The following diagram illustrates how a request moves through the Laravel application.

```text
┌─────────────────────┐
│       Browser       │
│       Client        │
└──────────┬──────────┘
           │
           │ HTTP Request
           ▼
┌─────────────────────┐
│    Route (web.php)  │
└──────────┬──────────┘
           │
           ▼
┌────────────────────────────┐
│     CompanyController      │
│                            │
│ home()                     │
│ about()                    │
│ services()                 │
│ contact()                  │
└──────────┬─────────────────┘
           │
           ▼
┌────────────────────────────┐
│        Blade View          │
│      resources/views/      │
└──────────┬─────────────────┘
           │
           ▼
┌─────────────────────┐
│    HTML Response    │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│       Browser       │
└─────────────────────┘
```

### Architecture Diagram Screenshot

![Laravel Architecture Diagram](documentation/laravel-architecture.png)

**Figure 1. Laravel MVC request flow from the browser to the Blade view and back to the browser.**

The architecture diagram should be saved in:

```text
documentation/laravel-architecture.png
```


# 5. Laravel Routing

## What is Routing?

**Routing** is the process of determining what should happen when a user visits a specific URL.

Laravel routes are defined in:

```text
routes/web.php
```

Routes connect URLs to controller methods.

For example:

```php
Route::get('/about', [CompanyController::class, 'about'])
    ->name('about');
```

When a user visits:

```text
/about
```

Laravel calls the `about()` method inside the `CompanyController`.


## Actual Route Definitions

The actual routes used in this project are:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;

Route::get('/', [CompanyController::class, 'home'])->name('home');
Route::get('/about', [CompanyController::class, 'about'])->name('about');
Route::get('/services', [CompanyController::class, 'services'])->name('services');
Route::get('/contact', [CompanyController::class, 'contact'])->name('contact');
```

## Route Explanation

### Home Route

```php
Route::get('/', [CompanyController::class, 'home'])->name('home');
```

This route handles the website's root URL `/`.

It calls:

```text
CompanyController
        ↓
home()
```

The route is named:

```text
home
```

### About Route

```php
Route::get('/about', [CompanyController::class, 'about'])->name('about');
```

This route handles:

```text
/about
```

It calls the:

```text
about()
```

method of the `CompanyController`.

The route is named:

```text
about
```

### Services Route

```php
Route::get('/services', [CompanyController::class, 'services'])->name('services');
```

This route handles:

```text
/services
```

It calls the:

```text
services()
```

method of the `CompanyController`.

The route is named:

```text
services
```

### Contact Route

```php
Route::get('/contact', [CompanyController::class, 'contact'])->name('contact');
```

This route handles:

```text
/contact
```

It calls the:

```text
contact()
```

method of the `CompanyController`.

The route is named:

```text
contact
```

## Named Routes

Named routes allow routes to have a specific name.

For example:

```php
->name('home')
```

The route can then be referenced using:

```php
route('home')
```

Other named routes in this project are:

```text
home
about
services
contact
```

Named routes make navigation easier to maintain because developers can use the route name instead of manually writing URLs.

## GET Requests

The project uses:

```php
Route::get()
```

A GET request is commonly used when retrieving or displaying information from a web application.

For example:

```php
Route::get('/services', [CompanyController::class, 'services'])
    ->name('services');
```

When the user accesses `/services`, Laravel processes the GET request and calls the `services()` method.


## Route Table

| URL         | HTTP Method | Controller          | Method       | Route Name |
| ----------- | ----------- | ------------------- | ------------ | ---------- |
| `/`         | GET         | `CompanyController` | `home()`     | `home`     |
| `/about`    | GET         | `CompanyController` | `about()`    | `about`    |
| `/services` | GET         | `CompanyController` | `services()` | `services` |
| `/contact`  | GET         | `CompanyController` | `contact()`  | `contact`  |


## Screenshot: 
![alt text](Screenshots/web.png)

The screenshot shows the four routes used by the Company Profile Website.

# 6. Controllers

## Purpose of Controllers

Controllers handle requests and connect routes to the appropriate views.

Instead of placing the page logic directly inside `web.php`, the controller keeps the application organized.

The controller used in this project is:
[text](app/Http/Controllers/CompanyController.php)

## Benefits of Controllers

Controllers provide several benefits:

* Keep route files organized.
* Separate application logic from routes.
* Connect routes to views.
* Make code easier to maintain.
* Group related methods together.
* Support the MVC architecture.
* Make the application easier to expand

# CompanyController

The `CompanyController` contains four methods:

```php
<?php

namespace App\Http\Controllers;

class CompanyController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
```

## Controller Methods

### `home()`

```php
public function home()
{
    return view('home');
}
```

This method returns the Home Blade view.


### `about()`

```php
public function about()
{
    return view('about');
}
```

This method returns the About Blade view.


### `services()`

```php
public function services()
{
    return view('services');
}
```

This method returns the Services Blade view.


### `contact()`

```php
public function contact()
{
    return view('contact');
}
```

This method returns the Contact Blade view.


## Controller Request Flow

For example, when a user visits:

```text
/about
```

the request follows this process:

```text
Browser
   ↓
/about
   ↓
web.php
   ↓
CompanyController
   ↓
about()
   ↓
about.blade.php
   ↓
HTML Response
   ↓
Browser
```

## Screenshot: CompanyController.php

![alt text](Screenshots/Controller.png)

**Figure 3. `CompanyController.php` containing the methods for the Home, About, Services, and Contact pages.**


# 7. Blade Templating Engine

## What is Blade?

**Blade** is Laravel's built-in templating engine.

Blade allows developers to create reusable templates while still using regular HTML.

Blade files use the:

```text
.blade.php
```

extension.

Example:

```text
resources/views/home.blade.php
resources/views/about.blade.php
resources/views/services.blade.php
resources/views/contact.blade.php
```

# Blade Layouts

A Blade layout is a reusable template that contains common elements shared by different pages.

For this project, common elements may include:

* Navigation bar
* Header
* Main content
* Footer

A layout prevents developers from repeating the same HTML code on every page.

Example:

```php
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

</head>

<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

</body>

</html>
```

---

# Blade Components / Partials

Reusable website sections can be placed in separate Blade files.

For example:

```text
resources/views/partials/navbar.blade.php
resources/views/partials/footer.blade.php
```

These can be inserted using:

```php
@include('partials.navbar')
```

and:

```php
@include('partials.footer')
```

This allows the same navigation bar and footer to be reused throughout the website.


# @extends

The `@extends` directive allows a Blade page to inherit a layout.

Example:

```php
@extends('layouts.app')
```

This means that the page uses:

```text
resources/views/layouts/app.blade.php
```

as its main layout.


# @section

The `@section` directive defines content that will be placed into a section of the layout.

Example:

```php
@section('content')

<h1>Welcome to Our Company</h1>

<p>
    Welcome to our Company Profile Website.
</p>

@endsection
```

# @yield

The `@yield` directive defines the location where section content will appear.

Example:

```php
@yield('content')
```

A child page can provide content using:

```php
@section('content')

<h1>Home Page</h1>

@endsection
```

The content will appear in the location of `@yield('content')`.


# @include

The `@include` directive allows a Blade file to be inserted into another Blade file.

Example:

```php
@include('partials.navbar')
```

This makes it possible to reuse the navigation bar across multiple pages.


# Sample Blade Page

A sample Blade page can look like this:

```php
@extends('layouts.app')

@section('title', 'About Us')

@section('content')

<h1>About Our Company</h1>

<p>
    Learn more about our company and the services
    we provide to our customers.
</p>

@endsection
```

# Blade Folder Structure

The Blade views are organized as follows:

```text
resources/
└── views/
    │
    ├── layouts/
    │   └── app.blade.php
    │
    ├── partials/
    │   ├── navbar.blade.php
    │   └── footer.blade.php
    │
    ├── home.blade.php
    ├── about.blade.php
    ├── services.blade.php
    └── contact.blade.php
```

## Screenshot: Blade Layout

![alt text](<Screenshots/Blade Layout.png>)

**Figure 4. Blade layout used to provide reusable website structure.**

## Screenshot: Blade View

![alt text](<Screenshots/Blade View.png>)

**Figure 5. Example Blade view using `@extends` and `@section`.**

# 8. Laravel Folder Structure

Laravel provides an organized folder structure where different folders have different responsibilities.

## `app/`

The `app/` directory contains the main application code.

It contains important application files such as controllers and models.

The controller for this project is located at:

```text
app/Http/Controllers/CompanyController.php
```

## `routes/`

The `routes/` directory contains the application's routes.

The main web routes are located at:

```text
routes/web.php
```

This file determines which controller method should handle each URL.

## `resources/`

The `resources/` directory contains application resources.

For this project, the Blade views are located inside:

```text
resources/views/
```

Examples include:

```text
home.blade.php
about.blade.php
services.blade.php
contact.blade.php
```

## `public/`

The `public/` directory contains files that are accessible to the browser.

These can include:

* Images
* CSS
* JavaScript
* Other public assets

## `bootstrap/`

The `bootstrap/` directory contains files required to initialize the Laravel framework.

It also contains cached framework files.

## `config/`

The `config/` directory contains configuration files for the Laravel application.

It includes configuration for different parts of the application such as:

* Application settings
* Database
* Mail
* Filesystems
* Services

# 9. Screenshots

This section contains screenshots showing the completed website and important Laravel files.

## Home Page

![alt text](<Screenshots/Home Page.png>)

**Figure 6. Home page of the Company Profile Website.**

The Home page serves as the main landing page of the website.

## About Page

![alt text](<Screenshots/About Page.png>)

**Figure 7. About page of the Company Profile Website.**

The About page provides information about the company.

## Services Page

![alt text](<Screenshots/Service Page.png>)

**Figure 8. Services page of the Company Profile Website.**

The Services page presents the services offered by the company.

## Contact Page

![alt text](<Screenshots/Contact Page.png>)

**Figure 9. Contact page of the Company Profile Website.**

The Contact page provides visitors with information for contacting the company.

## Navigation Bar

![alt text](<Screenshots/Navigation Bar.png>)

**Figure 10. Navigation bar used to navigate between the Home, About, Services, and Contact pages.**

## Footer

![alt text](Screenshots/Footer.png)

**Figure 11. Footer section of the Company Profile Website.**

## Route Definitions

![alt text](<Screenshots/Route Definitions.png>)

**Figure 12. Route definitions in `routes/web.php`.**

## Controller

![alt text](Screenshots/Controller.png)

**Figure 13. `CompanyController.php` containing the page methods.**

## Blade Layout

![alt text](<Screenshots/Blade Layout.png>)

**Figure 14. Reusable Blade layout used by the website.**


# 10. Problems Encountered

During the development of the project, several challenges were encountered.

## Problem 1: Route Not Found

One of the challenges encountered was a **404 Not Found** error when accessing a page.

This can happen when a requested URL does not have a corresponding route in:

```text
routes/web.php
```
For example, if the `/about` route is missing, Laravel cannot determine what should happen when the user accesses `/about`.

## Problem 2: View Not Found

Another challenge was the **View not found** error.

This happens when the controller attempts to return a Blade view that does not exist.

For example:

```php
return view('about');
```

requires:

```text
resources/views/about.blade.php
```

If the file is missing or incorrectly named, Laravel cannot find the view.

## Problem 3: Controller Namespace Issues

A controller namespace issue can occur when the controller is not imported correctly.

The following import is required in `web.php`:

```php
use App\Http\Controllers\CompanyController;
```

Without the correct namespace, Laravel may not recognize:

```php
CompanyController::class
```

## Problem 4: Blade Syntax Errors

Blade syntax errors can occur when directives are not properly written or closed.

For example:

```php
@section('content')
```

must have:

```php
@endsection
```

If Blade directives are not properly closed, the page may not render correctly.


# 11. Solutions

## Solution 1: Route Not Found

The routes in:

```text
routes/web.php
```

were checked and properly connected to the controller methods.

The correct routes are:

```php
Route::get('/', [CompanyController::class, 'home'])->name('home');
Route::get('/about', [CompanyController::class, 'about'])->name('about');
Route::get('/services', [CompanyController::class, 'services'])->name('services');
Route::get('/contact', [CompanyController::class, 'contact'])->name('contact');
```

Each URL was then tested in the browser.

## Solution 2: View Not Found

The required Blade files were created inside:

```text
resources/views/
```

For example:

```text
resources/views/about.blade.php
```

The controller was also checked to ensure that the view name matched the file name.

```php
return view('about');
```

## Solution 3: Controller Namespace Issues

The correct controller namespace was added to `web.php`:

```php
use App\Http\Controllers\CompanyController;
```

This allowed Laravel to correctly locate the controller.

## Solution 4: Blade Syntax Errors

The Blade syntax was checked carefully.

For example:

```php
@section('content')

    <h1>Welcome</h1>

@endsection
```

The layout was also checked to make sure that the correct `@yield` sections were available.

# 12. Reflection

Developing this Laravel Company Profile Website helped me understand how the MVC architecture works in an actual web application. Before working with Laravel, I mainly viewed a website as a collection of HTML, CSS, and other files. Through this project, I learned that a framework such as Laravel provides a structured way to organize different responsibilities in an application. This makes development more organized and easier to maintain.

One of the most important concepts I learned is MVC, which stands for Model, View, and Controller. The Model is responsible for handling data and database operations, the View is responsible for the user interface, and the Controller handles application logic between the request and the view. Although this project mainly focused on routes, controllers, and Blade views, it helped me understand why separating these responsibilities is important.

Separation of concerns is important because it prevents different types of code from becoming mixed together. Routes should mainly determine where requests should go, controllers should handle application logic, and views should focus on displaying information to users. If all of these were placed in one file, the application would become more difficult to understand, maintain, and debug. Separating responsibilities makes the code cleaner and easier to modify.

I also learned how routes, controllers, and views work together. When a user enters a URL in the browser, Laravel checks the routes defined in `web.php`. The route identifies the controller and method responsible for handling the request. The controller then returns the appropriate Blade view. Laravel processes the view and sends an HTML response back to the browser. Understanding this process helped me understand what happens when a user navigates from one page to another.

Another important lesson was learning how Blade layouts and reusable components reduce duplicate code. Using `@extends`, `@section`, `@yield`, and `@include` allows developers to create common layouts, navigation bars, and footers that can be reused across different pages. This makes the application more consistent and easier to maintain.

The MVC architecture can also be applied to larger enterprise systems. Large applications can contain many controllers, models, views, services, and database operations. A structured architecture allows developers to organize these components and work on different parts of the system efficiently. It also allows new features to be added without making the entire application difficult to manage.

Overall, this project improved my understanding of Laravel, MVC, routing, controllers, and Blade. It taught me that good application architecture is not only about making a website functional, but also about making the code organized, reusable, maintainable, and scalable.


# 13. References

Laravel. (n.d.). *Laravel documentation*. Retrieved August 15, 2026, from https://laravel.com/docs

MDN Web Docs. (n.d.). *MDN Web Docs*. Mozilla. Retrieved August 15, 2026, from https://developer.mozilla.org/

PHP Documentation Group. (n.d.). *PHP manual*. Retrieved August 15, 2026, from https://www.php.net/docs.php

Tailwind Labs. (n.d.). *Tailwind CSS documentation*. Retrieved August 15, 2026, from https://tailwindcss.com/docs


# Documentation Folder Structure

The screenshots and architecture diagram should be stored inside the `documentation/` folder.

```text
documentation/
│
├── laravel-architecture.png
│
└── screenshots/
    ├── home.png
    ├── about.png
    ├── services.png
    ├── contact.png
    ├── navbar.png
    ├── footer.png
    ├── routes.png
    ├── company-controller.png
    ├── blade-layout.png
    └── blade-view.png
```


# Final Project Structure

The Laravel project should have a structure similar to:

```text
project/
│
├── app/
│   └── Http/
│       └── Controllers/
│           └── CompanyController.php
│
├── bootstrap/
│
├── config/
│
├── public/
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       │
│       ├── Components/
│       │   ├── navbar.blade.php
│       │   └── footer.blade.php
│       │
|       └── Pages/
│           ├── home.blade.php
│           ├──about.blade.php
│           ├── services.blade.php
│           └──contact.blade.php
│
├── routes/
│   └── web.php
│
├── documentation/
│   ├── laravel-architecture.png
│   └── screenshots/
│       ├── home.png
│       ├── about.png
│       ├── services.png
│       ├── contact.png
│       ├── navbar.png
│       ├── footer.png
│       ├── routes.png
│       ├── company-controller.png
│       ├── blade-layout.png
│       └── blade-view.png
│
└── README.md
```

# Conclusion

The Laravel Company Profile Website demonstrates the basic implementation of Laravel's MVC architecture.

The project connects the browser, routes, controller, and Blade views through the following process:

```text
Browser
   ↓
Route (web.php)
   ↓
CompanyController
   ↓
Blade View
   ↓
HTML Response
   ↓
Browser
```

The project successfully demonstrates Laravel routing, named routes, GET requests, controllers, controller methods, Blade templating, reusable layouts, and Laravel's folder structure.

These concepts provide a strong foundation for developing larger and more complex Laravel applications in the future.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
