<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$specification = <<<'CODE'
{
  "operations": {
    "hello.getMessage": {
      "description": "Returns a hello world message",
      "method": "GET",
      "path": "/hello/world",
      "return": {
        "schema": {
          "type": "reference",
          "target": "HelloWorld"
        }
      }
    }
  },
  "definitions": {
    "HelloWorld": {
      "type": "struct",
      "properties": {
        "message": {
          "type": "string"
        }
      }
    }
  }
}
CODE;

$cli = <<<'CODE'
# client SDK
sdkgen generate client-typescript typeapi.json ./src/sdk

# server stub
sdkgen generate server-typescript typeapi.json ./server
CODE;

$config = <<<'CODE'
{
  "type": "client-typescript",
  "require": {
    "./typeapi.json": {
      "target": "./src/sdk"
    }
  }
}
CODE;

$docker = <<<'CODE'
docker run --rm \
  -e SDKGEN_CLIENT_ID -e SDKGEN_CLIENT_SECRET \
  -v "$PWD:/usr/src/sdkgen/input" \
  apiootech/sdkgen:0.6
CODE;

$action = <<<'CODE'
name: SDKgen
on:
  - workflow_dispatch
permissions:
  contents: write
jobs:
  generate:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: apioo/sdkgen-generator-action@v0.6.0
        with:
          client_id: '${{ secrets.SDKGEN_CLIENT_ID }}'
          client_secret: '${{ secrets.SDKGEN_CLIENT_SECRET }}'
CODE;

$client = <<<'CODE'
import { Anonymous } from 'sdkgen-client';
import { Client } from './sdk/Client';

const client = new Client('http://127.0.0.1:8080', new Anonymous());

const response = await client.hello().getMessage();

console.log(response.message);
CODE;

$methods = [
    'cli' => 'CLI',
    'docker' => 'Docker',
    'action' => 'GitHub Action',
    'sandbox' => 'Sandbox',
];
?>

<section class="section site-section">
  <div class="container">
    <h1 class="title">Getting Started</h1>
    <p class="subtitle is-5 site-narrow">From your first specification to a working client in three steps.</p>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">1. Describe your API</h2>
    <p class="mb-4 site-narrow">Create a file <code>typeapi.json</code>. Every endpoint is an entry under <code>operations</code>, its types
      are described under <code>definitions</code>.</p>
    <div class="site-narrow">
      <figure class="code-file is-auto">
        <figcaption><span>typeapi.json</span></figcaption>
        <pre><code class="language-json"><?php echo htmlspecialchars($specification); ?></code></pre>
      </figure>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">2. Generate code</h2>
    <p class="mb-4 site-narrow">The <a href="https://sdkgen.app/">SDKgen</a> code generator turns the specification into a client SDK or a
      server stub. The examples use TypeScript, see the <a href="https://sdkgen.app/integration">SDKgen documentation</a> for all options.</p>
    <div class="site-narrow" data-tabs>
      <div class="tabs">
        <ul>
<?php foreach ($methods as $key => $label): ?>
          <li<?php echo $key === 'cli' ? ' class="is-active"' : ''; ?>><a href="#<?php echo $key; ?>" data-tab="<?php echo $key; ?>"><?php echo $label; ?></a></li>
<?php endforeach; ?>
        </ul>
      </div>
      <div class="content" data-pane="cli">
        <p>Download the CLI from its <a href="https://github.com/apioo/sdkgen-cli/releases">release page</a>, put the binary on your
          <code>PATH</code> and rename it to <code>sdkgen</code>. Server stubs need version 0.6.0 or newer.</p>
        <pre><code class="language-bash"><?php echo htmlspecialchars($cli); ?></code></pre>
        <p>The CLI sends your specification to the SDKgen service. It works without an account, though with a stricter rate limit.</p>
      </div>
      <div class="content is-hidden" data-pane="docker">
        <p>Add a <code>sdkgen.json</code> file to your project:</p>
        <pre><code class="language-json"><?php echo htmlspecialchars($config); ?></code></pre>
        <p>Then run the image in the same folder. Note that it deletes the files directly inside the target folder before it
          generates the code.</p>
        <pre><code class="language-bash"><?php echo htmlspecialchars($docker); ?></code></pre>
      </div>
      <div class="content is-hidden" data-pane="action">
        <p>Add a <code>sdkgen.json</code> file to your repository:</p>
        <pre><code class="language-json"><?php echo htmlspecialchars($config); ?></code></pre>
        <p>Store your <a href="https://sdkgen.app/">SDKgen</a> credentials as repository secrets and add the workflow
          <code>.github/workflows/sdkgen.yml</code>. It commits the generated code. Note that it deletes the files directly inside
          the target folder before it generates the code.</p>
        <pre><code class="language-yaml"><?php echo htmlspecialchars($action); ?></code></pre>
      </div>
      <div class="content is-hidden" data-pane="sandbox">
        <p>Design your specification in the <a href="https://sandbox.sdkgen.app/">Sandbox</a> and generate code in the browser, without
          installing anything.</p>
      </div>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">3. Call your API</h2>
    <p class="mb-4 site-narrow">Install the runtime library with <code>npm install sdkgen-client</code> and use the generated client. On the
      server you only implement your business logic.</p>
    <div class="site-narrow">
      <figure class="code-file is-auto mb-5">
        <figcaption><span>client.ts</span></figcaption>
        <pre><code class="language-typescript"><?php echo htmlspecialchars($client); ?></code></pre>
      </figure>
    </div>
    <div class="buttons">
      <a class="button is-link" href="<?php echo $router->getAbsolutePath([\App\Controller\Integration::class, 'show']); ?>">See all languages</a>
      <a class="button" href="<?php echo $router->getAbsolutePath([\App\Controller\Specification::class, 'show']); ?>">Read the Specification</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
