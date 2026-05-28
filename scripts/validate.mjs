import { existsSync, readFileSync, readdirSync, statSync } from 'node:fs';
import { join, relative } from 'node:path';

const root = process.cwd();

const requiredFiles = [
  'composer.json',
  'src/MakePayBundle.php',
  'src/DependencyInjection/Configuration.php',
  'src/DependencyInjection/MakePayExtension.php',
  'src/Client/MakePayClient.php',
  'src/Controller/WebhookController.php',
  'src/Event/MakePayWebhookEvent.php',
  'src/Webhook/WebhookVerifier.php',
  'config/services.yaml',
  'config/routes.yaml',
  'tests/Client/MakePayClientTest.php',
  'tests/DependencyInjection/MakePayExtensionTest.php',
  'tests/Webhook/WebhookVerifierTest.php',
  'README.md',
  'CHANGELOG.md',
  'LICENSE',
  'SECURITY.md',
  'CONTRIBUTING.md',
  'docs/ROADMAP.md',
  'docs/REPOSITORY_PROTECTION.md',
  '.github/workflows/validate.yml',
  '.github/dependabot.yml',
];

const forbidden = [
  new RegExp('Jo' + 'zef', 'i'),
  new RegExp('orange' + 'btc', 'i'),
  new RegExp('vcp' + '_[A-Za-z0-9]+'),
  new RegExp('sbp' + '_[A-Za-z0-9]+'),
  new RegExp('Payments' + '2025'),
];

function fail(message) {
  console.error(`validate: ${message}`);
  process.exitCode = 1;
}

function walk(dir) {
  const entries = [];
  for (const name of readdirSync(dir)) {
    if (['.git', 'vendor', 'node_modules', '.phpunit.cache'].includes(name)) {
      continue;
    }

    const path = join(dir, name);
    const stat = statSync(path);
    if (stat.isDirectory()) {
      entries.push(...walk(path));
    } else {
      entries.push(path);
    }
  }
  return entries;
}

for (const file of requiredFiles) {
  if (!existsSync(join(root, file))) {
    fail(`missing ${file}`);
  }
}

const composer = JSON.parse(readFileSync(join(root, 'composer.json'), 'utf8'));
if (composer.name !== 'makepay/symfony-bundle') {
  fail('composer package name must be makepay/symfony-bundle');
}
if (composer.type !== 'symfony-bundle') {
  fail('composer type must be symfony-bundle');
}
if (!composer.require?.['symfony/http-client'] || !composer.require?.['symfony/http-kernel']) {
  fail('composer must require Symfony HttpClient and HttpKernel');
}

const services = readFileSync(join(root, 'config/services.yaml'), 'utf8');
for (const expected of ['%make_pay.base_url%', '%make_pay.key_id%', '%make_pay.webhook_secret%']) {
  if (!services.includes(expected)) {
    fail(`services.yaml missing ${expected}`);
  }
}

const client = readFileSync(join(root, 'src/Client/MakePayClient.php'), 'utf8');
for (const expected of [
  'X-MakeCrypto-Key-Id',
  'X-MakeCrypto-Key-Secret',
  '/api/partner/v1/makepay/payment-links',
  '/api/partner/v1/makepay/bookkeeping/invoices',
]) {
  if (!client.includes(expected)) {
    fail(`client missing ${expected}`);
  }
}

const webhook = readFileSync(join(root, 'src/Webhook/WebhookVerifier.php'), 'utf8');
for (const expected of ['hash_hmac', 'hash_equals', 'timestamp.raw_body']) {
  if (!webhook.includes(expected)) {
    fail(`webhook verifier missing ${expected}`);
  }
}

for (const path of walk(root)) {
  const rel = relative(root, path);
  if (/\.(png|jpg|jpeg|gif|webp|zip|tar|gz)$/i.test(rel)) {
    continue;
  }

  const content = readFileSync(path, 'utf8');
  for (const pattern of forbidden) {
    if (pattern.test(content)) {
      fail(`${rel} contains forbidden pattern ${pattern}`);
    }
  }
}

if (process.exitCode) {
  process.exit();
}

console.log('validate: Symfony bundle metadata and safety checks passed');
