<?php include __DIR__ . '/inc/header.php'; ?>
<?php
$specification = $router->getAbsolutePath([\App\Controller\Specification::class, 'show']);

$examples = [
    [
        'title' => 'Simple API',
        'description' => 'A simple GET endpoint which returns a hello world message.',
        'schema' => <<<'CODE'
{
  "operations": {
    "getMessage": {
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
}
CODE,
        'client' => <<<'CODE'
const client = new Client()
const response = await client.getMessage()

interface HelloWorld {
    message?: string
}
CODE,
    ],
    [
        'title' => 'Argument Query',
        'description' => 'Through the <code>arguments</code> keyword you can map values from the HTTP request to arguments, in this example we map query parameters to <code>startIndex</code> and <code>count</code>.',
        'schema' => <<<'CODE'
{
  "operations": {
    "getAll": {
      "method": "GET",
      "path": "/todo",
      "arguments": {
        "startIndex": {
          "in": "query",
          "schema": {
            "type": "integer"
          }
        },
        "count": {
          "in": "query",
          "schema": {
            "type": "integer"
          }
        }
      },
      "return": {
        "schema": {
          "type": "reference",
          "target": "Todos"
        }
      }
    }
  },
  "definitions": {
    "Todos": {
      "type": "struct",
      "properties": {
        "entries": {
          "type": "array",
          "schema": {
            "type": "reference",
            "target": "Todo"
          }
        }
      }
    },
    "Todo": {
      "type": "struct",
      "properties": {
        "title": {
          "type": "string"
        }
      }
    }
  }
}
CODE,
        'client' => <<<'CODE'
const client = new Client()
const response = await client.getAll(0, 10)

interface Todos {
    entries?: Todo[]
}
CODE,
    ],
    [
        'title' => 'Argument Body',
        'description' => 'In this example we map the HTTP request body to the <code>payload</code> argument.',
        'schema' => <<<'CODE'
{
  "operations": {
    "create": {
      "method": "POST",
      "path": "/todo",
      "arguments": {
        "payload": {
          "in": "body",
          "schema": {
            "type": "reference",
            "target": "Todo"
          }
        }
      },
      "return": {
        "schema": {
          "type": "reference",
          "target": "Message"
        }
      }
    }
  },
  "definitions": {
    "Todo": {
      "type": "struct",
      "properties": {
        "title": {
          "type": "string"
        }
      }
    },
    "Message": {
      "type": "struct",
      "properties": {
        "success": {
          "type": "boolean"
        },
        "message": {
          "type": "string"
        }
      }
    }
  }
}
CODE,
        'client' => <<<'CODE'
const client = new Client()
const response = await client.create({
    title: "hello world"
})

interface Message {
    success?: boolean
    message?: string
}
CODE,
    ],
    [
        'title' => 'Throws',
        'description' => 'Define specific error payloads, the generated client will then also throw an exception in case of error codes.',
        'schema' => <<<'CODE'
{
  "operations": {
    "getMessage": {
      "method": "GET",
      "path": "/hello/world",
      "return": {
        "schema": {
          "type": "reference",
          "target": "HelloWorld"
        }
      },
      "throws": [
        {
          "code": 500,
          "schema": {
            "type": "reference",
            "target": "Error"
          }
        }
      ]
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
}
CODE,
        'client' => <<<'CODE'
try {
    const response = await client.getMessage()
} catch (e) {
    if (e instanceof ErrorException) {
        const error = e.getPayload()
    }
}
CODE,
    ],
    [
        'title' => 'Operation Group',
        'description' => 'Through the dot notation at the operation key you can group your operations into logical units.',
        'schema' => <<<'CODE'
{
  "operations": {
    "todo.create": {
      "method": "POST",
      "path": "/todo",
      "arguments": {
        "payload": {
          "in": "body",
          "schema": {
            "type": "reference",
            "target": "Todo"
          }
        }
      },
      "return": {
        "schema": {
          "type": "reference",
          "target": "Message"
        }
      }
    },
    "product.create": {
      "method": "POST",
      "path": "/product",
      "arguments": {
        "payload": {
          "in": "body",
          "schema": {
            "type": "reference",
            "target": "Product"
          }
        }
      },
      "return": {
        "schema": {
          "type": "reference",
          "target": "Message"
        }
      }
    }
  },
  "definitions": {
    "Todo": {
      "type": "struct",
      "properties": {
        "title": {
          "type": "string"
        }
      }
    },
    "Product": {
      "type": "struct",
      "properties": {
        "title": {
          "type": "string"
        }
      }
    },
    "Message": {
      "type": "struct",
      "properties": {
        "success": {
          "type": "boolean"
        },
        "message": {
          "type": "string"
        }
      }
    }
  }
}
CODE,
        'client' => <<<'CODE'
const client = new Client()

await client.todo().create(payload)
await client.product().create(payload)
CODE,
    ],
];

$targets = [
    'C#' => [['RestSharp', 'https://restsharp.dev/'], ['ASP.NET Core', 'https://learn.microsoft.com/en-us/aspnet/core/web-api/']],
    'Go' => [['net/http', 'https://pkg.go.dev/net/http'], ['net/http', 'https://pkg.go.dev/net/http']],
    'Java' => [['Apache HttpClient', 'https://hc.apache.org/index.html'], ['Spring', 'https://spring.io/']],
    'PHP' => [['Guzzle', 'https://docs.guzzlephp.org/en/stable/'], ['Symfony', 'https://symfony.com/']],
    'Python' => [['Requests', 'https://requests.readthedocs.io/en/latest/'], ['FastAPI', 'https://fastapi.tiangolo.com/']],
    'Rust' => [['reqwest', 'https://docs.rs/reqwest'], ['axum', 'https://github.com/tokio-rs/axum']],
    'TypeScript' => [['Fetch', 'https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API'], ['NestJS', 'https://nestjs.com/']],
];
?>

<section class="section site-section">
  <div class="container">
    <div class="site-narrow">
      <h1 class="title is-2">TypeAPI &ndash; An OpenAPI alternative for type-safe code generation.</h1>
      <p class="subtitle is-5 mt-2">A JSON format to describe REST APIs. Clean syntax, human-readable, and developer-first.</p>
      <div class="buttons">
        <a class="button is-link" href="<?php echo $specification; ?>">View Specification</a>
        <a class="button" href="<?php echo $router->getAbsolutePath([\App\Controller\GettingStarted::class, 'show']); ?>">Getting Started</a>
        <a class="button" href="https://sandbox.sdkgen.app">Try Generator</a>
      </div>
      <p class="is-size-7 has-text-grey">Version <?php echo $version; ?></p>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">How TypeAPI Works</h2>
    <p class="mb-6 site-narrow">Explore how TypeAPI handles everything from simple endpoints to complex technical scenarios with type-safe code generation.</p>
<?php foreach ($examples as $example): ?>
    <div class="mb-6">
      <h3 class="title is-5 mb-2"><?php echo $example['title']; ?></h3>
      <p class="mb-4 site-narrow"><?php echo $example['description']; ?></p>
      <div class="columns">
        <div class="column">
          <figure class="code-file">
            <figcaption><span>typeapi.json</span><span>Specification</span></figcaption>
            <pre><code class="language-json"><?php echo htmlspecialchars($example['schema']); ?></code></pre>
          </figure>
        </div>
        <div class="column">
          <figure class="code-file">
            <figcaption><span>Client SDK</span><span>TypeScript</span></figcaption>
            <pre><code class="language-typescript"><?php echo htmlspecialchars($example['client']); ?></code></pre>
          </figure>
        </div>
      </div>
    </div>
<?php endforeach; ?>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <div class="columns is-variable is-6">
      <div class="column">
        <h2 class="title is-4">Built for Modern Teams</h2>
        <div class="content">
          <p>The SDKgen code generator turns a TypeAPI specification into type-safe client SDKs and server stubs, which build on established libraries and frameworks of each ecosystem.</p>
          <ul>
            <li>Client SDK generation</li>
            <li>Server stub generation</li>
            <li>Typed request and response models</li>
            <li>Typed error handling</li>
          </ul>
        </div>
      </div>
      <div class="column">
        <div class="table-container">
          <table class="table is-fullwidth is-hoverable">
            <thead>
              <tr><th>Language</th><th>Client</th><th>Server</th></tr>
            </thead>
            <tbody>
<?php foreach ($targets as $language => [$client, $server]): ?>
              <tr>
                <td><?php echo $language; ?></td>
                <td><a href="<?php echo $client[1]; ?>"><?php echo $client[0]; ?></a></td>
                <td><a href="<?php echo $server[1]; ?>"><?php echo $server[0]; ?></a></td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container">
    <h2 class="title is-4">Ready to build better APIs?</h2>
    <p class="mb-4">Join the ecosystem of tools designed for the next generation of type-safe backend development.</p>
    <div class="buttons">
      <a class="button is-link" href="<?php echo $router->getAbsolutePath([\App\Controller\GettingStarted::class, 'show']); ?>">Get Started</a>
      <a class="button" href="https://discord.gg/eMrMgwsc6e">Discord Community</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
