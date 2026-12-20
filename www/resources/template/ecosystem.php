<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$projects = [
    ['TypeSchema', 'The definitive language-neutral data modeling format designed for generating clean, type-safe data models.', 'Documentation', 'https://typeschema.org/'],
    ['SDKgen', 'Transform API definitions into production-ready SDKs across 10+ languages. Automatic and consistent.', 'Generate', 'https://sdkgen.app/'],
    ['TypeHub', 'A centralized hub for designing, discovering, and versioning your API specifications with team governance.', 'Visit TypeHub', 'https://typehub.cloud/'],
];

$tools = [
    ['Sandbox', 'Online UI editor to design a TypeAPI specification', null, 'Try online', 'https://sandbox.sdkgen.app/'],
    ['Electron', 'Electron version of the online UI editor', null, 'View on GitHub', 'https://github.com/apioo/sdkgen-electron'],
    ['CLI', 'The powerful command-line interface for local code generation.', '$ sdkgen install', 'CLI documentation', 'https://github.com/apioo/sdkgen-cli'],
    ['Docker', 'Containerized generator for easy deployment.', '$ docker compose up', 'Docker Hub', 'https://hub.docker.com/r/apiootech/sdkgen'],
    ['GitHub Action', 'GitHub action to automatically generate code based on a TypeAPI specification', null, 'Marketplace', 'https://github.com/marketplace/actions/sdkgen-code-generator'],
    ['REST API', 'REST API to integrate the code generator', null, 'API documentation', 'https://api.sdkgen.app/apps/redoc/'],
];

$models = [
    ['.NET / C#', 'NuGet', 'https://www.nuget.org/packages/TypeAPI.Model/', 'csharp'],
    ['Go', null, null, 'go'],
    ['Java', 'Maven', 'https://central.sonatype.com/artifact/org.typeapi/model', 'java'],
    ['TypeScript / JS', 'NPM', 'https://www.npmjs.com/package/typeapi-model', 'javascript'],
    ['PHP', 'Packagist', 'https://packagist.org/packages/typeapi/model', 'php'],
    ['Python', 'PyPI', 'https://pypi.org/project/typeapi-model/', 'python'],
];
?>

<section class="section site-section">
  <div class="container">
    <h1 class="title">Ecosystem</h1>
    <div class="columns">
<?php foreach ($projects as [$name, $description, $label, $link]): ?>
      <div class="column">
        <div class="box entry">
          <h2 class="title is-5 mb-2"><?php echo $name; ?></h2>
          <p class="mb-4"><?php echo $description; ?></p>
          <a href="<?php echo $link; ?>"><?php echo $label; ?> &rarr;</a>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Tools</h2>
    <p class="mb-5">Enhance your workflow with official TypeAPI utilities designed for the terminal and the browser.</p>
    <div class="columns is-multiline">
<?php foreach ($tools as [$name, $description, $command, $label, $link]): ?>
      <div class="column is-half-tablet is-one-third-desktop">
        <div class="box entry">
          <h3 class="title is-5 mb-2"><?php echo $name; ?></h3>
          <p class="mb-4"><?php echo $description; ?></p>
<?php if ($command !== null): ?>
          <p class="mb-4"><code><?php echo $command; ?></code></p>
<?php endif; ?>
          <a href="<?php echo $link; ?>"><?php echo $label; ?> &rarr;</a>
        </div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Supported Language Ecosystems</h2>
    <p class="mb-5 site-narrow">Auto-generated DTO models used to parse or generate TypeAPI specifications. Since the TypeAPI specification is itself described via TypeSchema, these models are automatically kept in sync with the latest standard, providing a reliable foundation for building custom generators.</p>
    <div class="table-container">
      <table class="table is-fullwidth is-hoverable">
        <thead>
          <tr><th>Language</th><th>Package Manager</th><th>Source</th></tr>
        </thead>
        <tbody>
<?php foreach ($models as [$language, $manager, $package, $repository]): ?>
          <tr>
            <td><?php echo $language; ?></td>
            <td><?php if ($package !== null): ?><a href="<?php echo $package; ?>"><?php echo $manager; ?></a><?php else: ?>&ndash;<?php endif; ?></td>
            <td><a href="https://github.com/apioo/typeapi-model-<?php echo $repository; ?>">GitHub</a></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
