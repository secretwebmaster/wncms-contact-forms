## Changelog

## v1.1.0 – 2025-12-27

-   Captcha support for contact forms (image endpoint + server-side validation)
-   Reusable backend form partial for contact form options (`form-items.blade.php`)
-   Bulk status actions and improved status display for form submissions
-   Backend submissions list supports keyword search with `key=value` syntax
-   Display submission columns using option display names instead of raw JSON keys
-   Frontend contact form rendering structure with unified wrapper and CSS classes
-   Frontend submission UX (required validation, auto clear inputs, captcha reload)
-   Translation system normalized across EN / zh_TW / zh_CN / JA with override support
-   Add `$packageId` and `$modelKey` metadata to core models
-   Expose `ContactFormManager::resource()` for frontend/API usage
-   Normalize ServiceProvider base path handling

---

## v1.0.0 – 2025-10-23

-   Initial release of `wncms-contact-forms`
-   ContactForm, ContactFormOption, ContactFormSubmission models
-   Backend management for forms, options, and submissions
-   Frontend form rendering and AJAX submission handling
-   Notification job and seeder integration
-   Multilingual support (EN, zh_TW, zh_CN, JA)
