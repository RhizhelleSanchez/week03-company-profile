# Company Profile Website

**ITST 302 – Client-Server Technologies**  
**Week 3 Laboratory Activity**  
**Mini Project 02 – Company Profile Website using Laravel MVC**

## Introduction

### What is a Company Profile Website?

A **Company Profile Website** is a website that provides information about a company, its background, services, mission, vision, and contact details. It serves as the company's online identity where visitors can learn more about the business and what it offers.

### Why Businesses Need One

Businesses need a company profile website to **establish an online presence**, build credibility, and make important information easily accessible to customers. A professional website also helps businesses reach more people, showcase their services, and provide customers with a convenient way to contact them.

### Purpose of the Project

The purpose of this project is to develop a **responsive multi-page Company Profile Website using Laravel MVC**. The project demonstrates the use of Laravel **routing, controllers, Blade templates, reusable layouts, and components** while following proper project organization and separation of concerns.

## Objectives

- Understand Laravel MVC architecture.
- Create and manage Laravel routes.
- Develop a CompanyController.
- Build reusable Blade layouts.
- Create multiple pages using Blade.
- Implement reusable navigation and footer components.
- Apply responsive web design.
- Practice Git and GitHub version control.

                 +----------------+
                 |    Browser     |
                 +-------+--------+
                         |
                         | HTTP Request
                         v
                 +----------------+
                 |     Route      |
                 |   routes/      |
                 |    web.php     |
                 +-------+--------+
                         |
                         v
              +---------------------+
              |  CompanyController  |
              |     Controller      |
              +----------+----------+
                         |
                         v
              +---------------------+
              |    Blade View       |
              | resources/views/    |
              +----------+----------+
                         |
                         | HTML Response
                         v
                 +----------------+
                 |    Browser     |
                 +----------------+


## 5. Laravel Routing

### What is Routing?

Routing in Laravel is the process of defining which URL should respond to a specific user request. It connects a URL to a controller method that handles the request and returns the appropriate Blade view.

In this project, Laravel routing is used to connect the Home, About, Services, and Contact pages to the corresponding methods in the `CompanyController`.

### Named Routes

Named routes allow routes to have a specific name that can be used when creating links in the application.

For example:

```php
->name('home')

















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
