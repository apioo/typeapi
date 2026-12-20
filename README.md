# TypeAPI

TypeAPI is an OpenAPI alternative: a JSON format to describe REST APIs, designed for type-safe code generation. Describe
your API once and generate client SDKs and server stubs, instead of writing and maintaining them by hand.

[Website](https://typeapi.org) &middot;
[Getting Started](https://typeapi.org/getting-started) &middot;
[Specification](https://typeapi.org/specification) &middot;
[Integration](https://typeapi.org/integration) &middot;
[Migrating from OpenAPI](https://typeapi.org/migration/openapi)

The current version of the specification is **0.1.2**.

## Example

A specification lists the `operations` of your API and the `definitions` of its data models, which are described with
[TypeSchema](https://typeschema.org).

```json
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
        "message": { "type": "string" }
      }
    }
  }
}
```

The generated TypeScript client is fully typed:

```typescript
const client = new Client('http://127.0.0.1:8080', new Anonymous());

const response = await client.hello().getMessage();

console.log(response.message);
```

## Features

* Client SDKs for C#, Go, Java, PHP, Python, Rust and TypeScript
* Server stubs for the same languages, so you only implement your business logic
* Typed request and response models, including typed errors
* Operation groups through dot notation, i.e. `user.get`
* HTTP Basic, Bearer, API key and OAuth2 authorization

## Generate code

The easiest way is the [Sandbox](https://sandbox.sdkgen.app/), which lets you design a specification and generate code
in your browser.

With the [SDKgen CLI](https://github.com/apioo/sdkgen-cli/releases) (rename the binary to `sdkgen`) you can generate
from your terminal:

```bash
# client SDK
sdkgen generate client-typescript typeapi.json ./src/sdk

# server stub
sdkgen generate server-typescript typeapi.json ./server
```

The CLI sends your specification to the [SDKgen](https://sdkgen.app/) service. It works without an account, though with
a stricter rate limit. SDKgen also offers a Docker image, a GitHub Action and a REST API, see its
[integration documentation](https://sdkgen.app/integration).

## Models

These models describe the specification itself. Use them if you want to read or write TypeAPI documents, i.e. to build
your own code generator.

| Language   | Source                                                      | Package                                                          |
|------------|-------------------------------------------------------------|------------------------------------------------------------------|
| C#         | [GitHub](https://github.com/apioo/typeapi-model-csharp)     | [NuGet](https://www.nuget.org/packages/TypeAPI.Model/)           |
| Go         | [GitHub](https://github.com/apioo/typeapi-model-go)         |                                                                  |
| Java       | [GitHub](https://github.com/apioo/typeapi-model-java)       | [Maven](https://central.sonatype.com/artifact/org.typeapi/model) |
| JavaScript | [GitHub](https://github.com/apioo/typeapi-model-javascript) | [NPM](https://www.npmjs.com/package/typeapi-model)               |
| PHP        | [GitHub](https://github.com/apioo/typeapi-model-php)        | [Packagist](https://packagist.org/packages/typeapi/model)        |
| Python     | [GitHub](https://github.com/apioo/typeapi-model-python)     | [PyPI](https://pypi.org/project/typeapi-model/)                  |

## Repository

* [specification/typeapi.json](./specification/typeapi.json) is the meta specification, which describes TypeAPI with
  TypeSchema. It is automatically pushed to [TypeHub](https://app.typehub.cloud/d/typehub/typeapi), where you can view a
  rendered version and download the generated models.
* [validate/jsonschema.json](./validate/jsonschema.json) is a JSON Schema of the format, i.e. to validate a specification or to
  get auto-completion in your editor.
* [www](./www) contains the source of [typeapi.org](https://typeapi.org). Run `php build.php` in this folder after you
  have changed the CSS or JavaScript files.

## Related projects

* [TypeSchema](https://typeschema.org/) describes the data models used by TypeAPI
* [SDKgen](https://sdkgen.app/) generates client SDKs and server stubs
* [TypeHub](https://typehub.cloud/) lets you design and share specifications

## License

TypeAPI is released under the [MIT License](./LICENSE).
