</main>

<footer class="footer site-footer">
  <div class="container">
    <div class="columns">
      <div class="column is-5">
        <p class="has-text-weight-bold mb-2">TypeAPI</p>
        <p>A specification to describe REST APIs for type-safe code generation.</p>
        <p class="mt-3">Specification version <?php echo $version; ?></p>
        <p class="mt-3">Part of the <a href="https://apioo.de">Apioo-Project</a></p>
      </div>
      <div class="column">
        <p class="footer-title">Specification</p>
        <ul>
          <li><a href="<?php echo $router->getAbsolutePath([\App\Controller\GettingStarted::class, 'show']); ?>">Getting Started</a></li>
          <li><a href="<?php echo $router->getAbsolutePath([\App\Controller\Migration::class, 'show']); ?>">Migrating from OpenAPI</a></li>
          <li><a href="https://app.typehub.cloud/d/typehub/typeapi">TypeAPI</a></li>
          <li><a href="https://github.com/apioo/typeapi/blob/main/specification/typeapi.json">TypeAPI (GitHub)</a></li>
          <li><a href="https://app.typehub.cloud/d/typehub/typeschema">TypeSchema</a></li>
          <li><a href="https://github.com/apioo/typeschema/blob/master/specification/typeschema.json">TypeSchema (GitHub)</a></li>
        </ul>
      </div>
      <div class="column">
        <p class="footer-title">Links</p>
        <ul>
          <li><a href="https://typeapi.org/">TypeAPI</a></li>
          <li><a href="https://typeschema.org/">TypeSchema</a></li>
          <li><a href="https://typehub.cloud/">TypeHub</a></li>
          <li><a href="https://sdkgen.app/">SDKgen</a></li>
        </ul>
      </div>
      <div class="column">
        <p class="footer-title">Contact</p>
        <ul>
          <li><a href="https://discord.gg/eMrMgwsc6e">Discord</a></li>
          <li><a href="https://apioo.de/contact">Contact</a></li>
          <li><a href="https://apioo.de/imprint">Imprint</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>

</body>
</html>
