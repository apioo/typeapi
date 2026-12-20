<?php include __DIR__ . '/inc/header.php'; ?>

<section class="section">
  <div class="container">
    <div class="columns is-variable is-6">
      <aside class="column is-3">
        <nav class="menu spec-toc" aria-label="Table of contents">
          <p class="menu-label">Contents</p>
          <ul class="menu-list">
            <li><a href="#intro">1. Introduction</a>
              <ul>
                <li><a href="#goals">1.1 Goals</a></li>
                <li><a href="#non-goals">1.2 Non-Goals</a></li>
                <li><a href="#reasoning">1.3 Reasoning</a></li>
                <li><a href="#vision">1.4 Vision</a></li>
                <li><a href="#specification">1.5 Specification</a></li>
              </ul>
            </li>
            <li><a href="#operations">2. Operations</a>
              <ul>
                <li><a href="#return">2.1 Return</a></li>
                <li><a href="#arguments">2.2 Arguments</a></li>
                <li><a href="#throws">2.3 Throws</a></li>
                <li><a href="#properties">2.4 Operation Properties</a></li>
              </ul>
            </li>
            <li><a href="#definitions">3. Definitions</a></li>
            <li><a href="#security">4. Security</a></li>
            <li><a href="#root">5. Root</a></li>
          </ul>
        </nav>
      </aside>

      <div class="column is-8">
        <article class="content spec">
        <h1 class="title">Specification</h1>
        <p class="subtitle">An OpenAPI alternative to describe REST APIs for type-safe code generation.</p>
        <p class="is-size-7 has-text-grey">Version <?php echo $version; ?> &middot; <a href="https://github.com/apioo/typeapi/blob/main/specification/typeapi.json">typeapi.json</a></p>

        <!-- Section 1: Introduction -->
        <section id="intro">
            <h2>
                1. Introduction
            </h2>
            <p>
                This document describes the TypeAPI specification. The TypeAPI specification defines a JSON format to describe REST APIs for type-safe code generation.
            </p>
            <div id="goals">
                <h3>
                    1.1 Goals
                </h3>
                <ul>
                    <li>Enable the generation of clean, production-ready code.</li>
                    <li>Maintain a minimalist and stable core specification.</li>
                    <li>Optimize for strictly-typed and object-oriented programming paradigms.</li>
                    <li>Facilitate the straightforward implementation of custom code generation engines.</li>
                </ul>
            </div>
            <div id="non-goals">
                <h3>
                    1.2 Non-Goals
                </h3>
                <ul>
                    <li>Model the structure of non JSON payloads i.e. XML or form-encoded, they can only be declared through their content type.</li>
                    <li>Describe every possible API structure and JSON payload.</li>
                    <li>Providing complex JSON validation capabilities.</li>
                </ul>
            </div>
            <div id="reasoning">
                <h3>
                    1.3 Reasoning &amp; Motivation
                </h3>
                <h4>The Code Generation Imperative</h4>
                <p>
                    Modern software architecture relies heavily on cross-language API integration, automated SDK generation, and end-to-end type safety. To achieve reliable code generation across strongly typed languages (e.g., TypeScript, Java, C#, Go, Rust), an API description format must provide unambiguous, deterministic mapping to object-oriented and functional type systems.
                </p>
                <h4>Limitations of Existing Standards</h4>
                <p>
                    Industry-standard specifications such as OpenAPI and JSON Schema were primarily architected for validation and documentation of dynamic JSON payloads rather than strong static type modeling. Consequently, they introduce critical structural challenges for code generators:
                </p>
                <ul>
                    <li><b>Over-Flexibility & Ambiguity</b>: Constructs like complex dynamic validation keywords, loose pattern properties, and unrestricted anyOf/oneOf/allOf polymorphism often lack direct, idiomatic equivalents in statically typed target languages.</li>
                    <li><b>Non-Deterministic AST Mapping</b>: Generous schema flexibility forces code generators to rely on heuristic assumptions, language-specific vendor extensions (x-*), or fragile custom parser configurations.</li>
                    <li><b>Implementation Fragmentation</b>: Because generators must handle edge cases non-uniformly, generated client SDKs and server stubs across different languages frequently drift in behavior, structural representation, and type guarantees.</li>
                </ul>
                <h4>The TypeAPI Approach</h4>
                <p>
                    TypeAPI resolves this friction by establishing a strict, schema-first model explicitly optimized for code generation and cross-language interoperability.
                </p>
                <ul>
                    <li><b>Type-System Alignment</b>: TypeAPI eliminates schema constructs that cannot be cleanly mapped into native structural or nominal type models, guaranteeing deterministic code synthesis across target runtimes.</li>
                    <li><b>Zero Custom Extensions Required</b>: By standardizing object structures, primitive mappings, and endpoint operational layouts, TypeAPI removes the need for non-standard vendor annotations to achieve type safety.</li>
                    <li><b>Ecosystem Compatibility</b>: TypeAPI maintains structural bridgeability with OpenAPI and JSON Schema, allowing seamless import/export workflows while serving as an uncompromising foundation for automated toolchains.</li>
                </ul>
                <p>
                    By framing API definitions through the lens of program language semantics rather than dynamic validation constraints, TypeAPI ensures that client SDKs, server interfaces, and data models remain robust, predictable, and maintainable across their entire life cycle.
                </p>
            </div>
            <div id="vision">
                <h3>
                    1.4 Vision
                </h3>
                <p>
                    TypeAPI aims to standardize API integration by shifting the industry towards automated, specification-driven workflows. By providing a rigorous machine-readable definition, TypeAPI eliminates the requirement for manual client SDK development and ensures architectural consistency across disparate systems.
                </p>
                <h4>Client-Side Automation</h4>
                <p>
                    The specification facilitates the automatic generation of stable, type-safe client libraries. This enables seamless integration of external services without the overhead of manual implementation, allowing developers to interact with any TypeAPI-compliant service through a standardized interface.
                </p>
                <h4>Server-Side Abstraction</h4>
                <p>
                    TypeAPI decouples business logic from underlying server technology. The specification enables the generation of server stubs, controllers, and data models for diverse frameworks (e.g., Spring, Symfony), allowing for infrastructure migration or technology swaps with minimal impact on core implementation logic.
                </p>
                <h4>Code-First Integrity</h4>
                <p>
                    TypeAPI prioritizes a code-first approach to prevent specification drift. By deriving the API definition directly from implementation metadata, TypeAPI ensures that documentation remains a live, accurate reflection of the service. This methodology addresses the inherent limitations of design-first approaches by maintaining absolute synchronization between the specification and the deployed API at scale.
                </p>
            </div>
            <div id="specification">
                <h3>
                    1.5 Specification
                </h3>
                <p>
                    The complete details of the TypeAPI specification are hosted on TypeHub. You can explore the full interactive documentation and schema definitions at the <a href="https://app.typehub.cloud/d/typehub/typeapi">TypeHub Official Specification</a>.
                </p>
                <p>
                    The source of the specification is developed and maintained on GitHub. You can view the raw JSON definition and contribute to its development at the <a href="https://github.com/apioo/typeapi/blob/main/specification/typeapi.json">TypeAPI GitHub Repository</a>.
                </p>
            </div>
        </section>
        <!-- Section 2: Operations -->
        <section id="operations">
            <h2>
                2. Operations
            </h2>
            <p>
                Every TypeAPI has a Root definition. The Root must contain at least the <code>operations</code> and <code>definitions</code> keyword i.e.:
            </p>
            <pre><code class="language-json">{
    "operations": {
        "getMessage": { ... }
    },
    "definitions": {
        "TypeA": { ... },
        "TypeB": { ... }
    }
}</code></pre>
            <hr>
            <p>
                The <code>operations</code> keyword contains a map containing Operation objects. The key represents the identifier of this operation, through the dot notation i.e. <code>user.getMessage</code> you can group your operations into logical units.
            </p>
            <pre><code class="language-json">{
    "operations": {
        "getMessage": {
            "description": "Returns a hello world message",
            "method": "GET",
            "path": "/hello/world",
            "return": {
                "schema": {
                    "type": "reference",
                    "target": "Hello_World"
                }
            }
        }
    },
    "definitions": {
        "Hello_World": {
            "type": "struct",
            "properties": {
                "message": {
                    "type": "string"
                }
            }
        }
    }
}</code></pre>
            <div id="return">
                <h3>
                    2.1 Return
                </h3>
                <p>
                    Every operation can define a return type. In the above example the operation simply returns a <code>Hello_World</code> object. The status code is <code>200</code> by default and can be changed with the <code>code</code> keyword. If the payload cannot be described by a TypeSchema you can use <code>contentType</code> instead of <code>schema</code>:
                </p>
                <pre><code class="language-json">{
    "return": {
        "code": 200,
        "contentType": "text/plain"
    }
}</code></pre>
            </div>
            <div id="arguments">
                <h3>
                    2.2 Arguments
                </h3>
                <p>
                    Through the <code>arguments</code> keywords you can map values from the HTTP request to specific method arguments. In the following example we have an argument <code>status</code> which maps to a query parameter and an argument <code>payload</code> which contains the request payload.
                </p>
                <pre><code class="language-json">{
    "operations": {
        "insertMessage": {
            "description": "Inserts and returns a hello world message",
            "method": "POST",
            "path": "/hello/world",
            "arguments": {
                "status": {
                    "in": "query",
                    "schema": {
                        "type": "integer"
                    }
                },
                "payload": {
                    "in": "body",
                    "schema": {
                        "type": "reference",
                        "target": "Hello_World"
                    }
                }
            },
            "return": {
                "schema": {
                    "type": "reference",
                    "target": "Hello_World"
                }
            }
        }
    },
    "definitions": {
        "Hello_World": {
            "type": "struct",
            "properties": {
                "message": {
                    "type": "string"
                }
            }
        }
    }
}</code></pre>
                <p>This would map to the following HTTP request.</p>
                <pre><code class="language-plaintext">POST https://api.acme.com/hello/world?status=2
Content-Type: application/json

{
  "message": "Hello"
}</code></pre>
                <p>Every argument supports the following keywords:</p>
                <div class="table-container">
                    <table>
                        <thead><tr><th>Keyword</th><th>Description</th></tr></thead>
                        <tbody>
                            <tr><td><code>in</code></td><td>Location of the value: <code>path</code>, <code>query</code>, <code>header</code> or <code>body</code>.</td></tr>
                            <tr><td><code>schema</code></td><td>TypeSchema describing the value.</td></tr>
                            <tr><td><code>contentType</code></td><td>Content type of a payload which cannot be described by a TypeSchema.</td></tr>
                            <tr><td><code>name</code></td><td>Optional name of the parameter in the path, query or header, by default the key of the argument is used.</td></tr>
                        </tbody>
                    </table>
                </div>
                <p>An argument with <code>"in": "path"</code> requires a matching variable in the path, i.e. the path <code>/hello/:id</code> for an argument <code>id</code>.</p>
            </div>
            <div id="throws">
                <h3>
                    2.3 Throws
                </h3>
                <p>
                    Besides the return type an operation can return multiple exceptional states in case an error occurred. Every exceptional state is then mapped to a specific status code i.e. <code>404</code> or <code>500</code>. The generated client SDK will throw a fitting exception containing the JSON payload in case the server returns such an error response code. The client will either return the success response or throw an exception. This greatly simplifies error handling at your client code.
                </p>
                <pre><code class="language-json">{
    "operations": {
        "getMessage": {
            "description": "Returns a hello world message",
            "method": "POST",
            "path": "/hello/world",
            "return": {
                "schema": {
                    "type": "reference",
                    "target": "Hello_World"
                }
            },
            "throws": [{
                "code": 404,
                "schema": {
                    "type": "reference",
                    "target": "Error"
                }
            }, {
                "code": 500,
                "schema": {
                    "type": "reference",
                    "target": "Error"
                }
            }]
        }
    },
    "definitions": {
        "Hello_World": {
            "type": "struct",
            "properties": {
                "message": {
                    "type": "string"
                }
            }
        },
        "Error": {
            "type": "struct",
            "properties": {
                "message": {
                    "type": "string"
                }
            }
        }
    }
}</code></pre>
                <p>
                    The codes <code>499</code>, <code>599</code> and <code>999</code> are wildcards which can be used to catch all errors.
                </p>
            </div>
            <div id="properties">
                <h3>
                    2.4 Operation Properties
                </h3>
                <div class="table-container">
                    <table>
                        <thead><tr><th>Keyword</th><th>Description</th></tr></thead>
                        <tbody>
                            <tr><td><code>method</code></td><td>HTTP method, i.e. <code>GET</code> or <code>POST</code>.</td></tr>
                            <tr><td><code>path</code></td><td>HTTP path, may contain variables like <code>:id</code>.</td></tr>
                            <tr><td><code>return</code></td><td>The success response.</td></tr>
                            <tr><td><code>arguments</code></td><td>Map of arguments.</td></tr>
                            <tr><td><code>throws</code></td><td>List of error responses.</td></tr>
                            <tr><td><code>description</code></td><td>Short description, used for comments in the generated code.</td></tr>
                            <tr><td><code>stability</code></td><td><code>0</code> deprecated, <code>1</code> experimental (default), <code>2</code> stable, <code>3</code> legacy.</td></tr>
                            <tr><td><code>security</code></td><td>List of OAuth scopes required by this operation.</td></tr>
                            <tr><td><code>authorization</code></td><td>Whether the operation requires authorization, default <code>true</code>.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <!-- Section 3: Definitions -->
        <section id="definitions">
            <h2>
                3. Definitions
            </h2>
            <p>
                The <code>definitions</code> keyword maps to the <a href="https://app.typehub.cloud/d/typehub/typeschema">TypeSchema</a> specification and represents a map containing definition types like <code>struct</code>, <code>map</code> and <code>array</code>. Those types are then used to describe incoming and outgoing JSON payloads.
            </p>
        </section>
        <!-- Section 4: Security -->
        <section id="security">
            <h2>
                4. Security
            </h2>
            <p>
                The <code>security</code> keyword describes the authorization mechanism of the API, the following types are supported:
            </p>
            <div>
                <div>
                    <h4><code>apiKey</code></h4>
                    <p>Describes an API key which is passed as HTTP header or query parameter. The <code>in</code> keyword is <code>header</code> or <code>query</code> and <code>name</code> contains the name of the header or parameter i.e. <code>X-Api-Key</code>.</p>
                </div>
                <div>
                    <h4><code>httpBasic</code></h4>
                    <p>Describes an <code>Authorization</code> header using the Basic type. See <a href="https://datatracker.ietf.org/doc/html/rfc7617">RFC7617</a>, base64-encoded credentials.</p>
                </div>
                <div>
                    <h4><code>httpBearer</code></h4>
                    <p>Describes an <code>Authorization</code> header using the Bearer type. See <a href="https://datatracker.ietf.org/doc/html/rfc6750">RFC6750</a>, bearer tokens to access OAuth 2.0-protected resources.</p>
                </div>
                <div>
                    <h4><code>oauth2</code></h4>
                    <p>Describes an OAuth2 endpoint. The client will automatically request an access token using the <code>client_credentials</code> authorization grant on usage. The following keywords can be used: <code>tokenUrl</code>, <code>authorizationUrl</code> and optionally <code>scopes</code>.</p>
                </div>
            </div>
            <pre><code class="language-json">{
    "security": {
        "type": "httpBearer"
    },
    "operations": {
        "getMessage": { ... }
    },
    "definitions": {
        "Hello_World": { ... }
    }
}</code></pre>
        </section>
        <!-- Section 5: Root -->
        <section id="root">
            <h2>
                5. Root
            </h2>
            <p>
                A TypeAPI document is a TypeSchema document which additionally supports the following keywords:
            </p>
            <ul>
                <li><code>operations</code> &ndash; map of all operations of the API.</li>
                <li><code>security</code> &ndash; the default authorization mechanism of the API.</li>
                <li><code>baseUrl</code> &ndash; optional base URL of the service, if set users of a generated client do not need to provide it.</li>
            </ul>
        </section>
        </article>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
