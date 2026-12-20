<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$mapping = [
    ['<code>paths</code> and HTTP methods', '<code>operations</code>, a flat map with <code>method</code> and <code>path</code>'],
    ['<code>/todo/{id}</code>', '<code>/todo/:id</code>'],
    ['<code>operationId</code>', 'The key of the operation, dots group operations i.e. <code>todo.get</code>'],
    ['<code>summary</code>', '<code>description</code>'],
    ['<code>parameters</code>', '<code>arguments</code> with <code>in</code> set to <code>path</code>, <code>query</code> or <code>header</code>'],
    ['<code>requestBody</code>', 'An argument with <code>in</code> set to <code>body</code>'],
    ['<code>responses</code> 2xx', '<code>return</code>, one success response per operation'],
    ['<code>responses</code> 4xx and 5xx', '<code>throws</code>'],
    ['<code>components.schemas</code>', '<code>definitions</code>, described with <a href="https://typeschema.org/">TypeSchema</a>'],
    ['<code>securitySchemes</code>', '<code>security</code>, one mechanism for the whole API'],
    ['<code>servers</code>', '<code>baseUrl</code>'],
    ['<code>deprecated</code>', '<code>stability</code> set to <code>0</code>'],
];

$convert = <<<'CODE'
# convert replaces the content of the file, so work on a copy
cp openapi.json typeapi.json
sdkgen convert typeapi.json
CODE;

$parameters = <<<'CODE'
"/todo/{id}": {
  "parameters": [
    { "name": "id", "in": "path", "required": true, "schema": { "type": "integer" } }
  ],
  "get": { "operationId": "todo.get" }
}
CODE;
?>

<section class="section site-section">
  <div class="container">
    <h1 class="title">Migrating from OpenAPI</h1>
    <p class="subtitle is-5 site-narrow">OpenAPI describes any HTTP API in detail. TypeAPI describes less, so that generated code stays
      predictable in every language.</p>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">How the concepts map</h2>
    <div class="table-container site-narrow">
      <table class="table is-fullwidth is-hoverable">
        <thead>
          <tr><th>OpenAPI</th><th>TypeAPI</th></tr>
        </thead>
        <tbody>
<?php foreach ($mapping as [$openapi, $typeapi]): ?>
          <tr><td><?php echo $openapi; ?></td><td><?php echo $typeapi; ?></td></tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Convert your specification</h2>
    <p class="mb-4 site-narrow">The <a href="https://github.com/apioo/sdkgen-cli">SDKgen CLI</a> converts an OpenAPI specification in JSON
      format. It sends the file to the <a href="https://sdkgen.app/">SDKgen</a> service.</p>
    <div class="site-narrow">
      <figure class="code-file is-auto">
        <figcaption><span>Terminal</span></figcaption>
        <pre><code class="language-bash"><?php echo htmlspecialchars($convert); ?></code></pre>
      </figure>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Check the result</h2>
    <div class="content site-narrow">
      <p>The conversion is a starting point, please review these points:</p>
      <ul>
        <li><b>Path and header parameters</b>: parameters which are declared on an operation are currently converted to query parameters.
          Declare them on the path instead, as shown below, or correct <code>in</code> and <code>schema</code> afterwards.</li>
        <li><b>Operation names</b>: give every operation a unique <code>operationId</code>, it becomes the method name of your client.</li>
        <li><b>Base URL</b>: add <code>baseUrl</code> yourself, it is not taken over from <code>servers</code>.</li>
        <li><b>Responses</b>: only one success response per operation is kept.</li>
        <li><b>Security</b>: only one mechanism is supported, cookie parameters are not supported.</li>
        <li><b>Schemas</b>: validation keywords like <code>pattern</code> or <code>minLength</code> have no equivalent. Review schemas
          which use <code>oneOf</code>, <code>anyOf</code> or <code>allOf</code>.</li>
      </ul>
      <pre><code class="language-json"><?php echo htmlspecialchars($parameters); ?></code></pre>
    </div>
    <div class="buttons">
      <a class="button is-link" href="<?php echo $router->getAbsolutePath([\App\Controller\GettingStarted::class, 'show']); ?>">Generate code</a>
      <a class="button" href="<?php echo $router->getAbsolutePath([\App\Controller\Specification::class, 'show']); ?>">Read the Specification</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
