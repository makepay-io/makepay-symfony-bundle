# Contributing

Thanks for improving the MakePay Symfony bundle.

## Development

1. Run `composer install`.
2. Run `composer validate --strict`.
3. Run `vendor/bin/phpunit`.
4. Run `php scripts/lint.php`.
5. Run `npm run validate`.

Keep MakePay credentials server-side. Changes that affect payment link
creation, webhook verification, or event dispatch should include tests and a
short security note in the pull request.
