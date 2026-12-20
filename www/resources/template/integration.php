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
        "code": 200,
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

// every entry is a list of files: [file name, origin, content]
$languages = [
    'typescript' => [
        'name' => 'TypeScript',
        'client' => [
            ['client.ts', 'your code', <<<'CODE'
import { Anonymous } from 'sdkgen-client';
import { Client } from './sdk/Client';

const client = new Client('http://127.0.0.1:8080', new Anonymous());

const response = await client.hello().getMessage();

console.log(response.message);
CODE],
        ],
        'server' => [
            ['src/controller/hello.controller.ts', 'your code', <<<'CODE'
import { Controller, NotImplementedException } from '@nestjs/common';
import type { HelloWorld } from '../dto/HelloWorld.js';
import { HelloControllerBase } from './hello.controller.base.js';

@Controller()
export class HelloController extends HelloControllerBase {
  protected override async getMessage(): Promise<HelloWorld> {
    // @TODO implement business logic
    throw new NotImplementedException();
  }
}
CODE],
            ['src/controller/hello.controller.base.ts', 'generated', <<<'CODE'
import { Get, HttpCode } from '@nestjs/common';
import type { HelloWorld } from '../dto/HelloWorld.js';

export abstract class HelloControllerBase {
  @Get('/hello/world')
  @HttpCode(200)
  handleGetMessage(): Promise<HelloWorld> {
    return this.getMessage();
  }

  /**
   * GET /hello/world
   *
   * Returns a hello world message
   */
  protected abstract getMessage(): Promise<HelloWorld>;
}
CODE],
        ],
    ],
    'php' => [
        'name' => 'PHP',
        'client' => [
            ['client.php', 'your code', <<<'CODE'
<?php

require __DIR__ . '/vendor/autoload.php';

use Sdkgen\Client\Credentials\Anonymous;

$client = new Client('http://127.0.0.1:8080', new Anonymous());

$response = $client->hello()->getMessage();

echo $response->getMessage();
CODE],
        ],
        'server' => [
            ['src/Controller/HelloController.php', 'your code', <<<'CODE'
<?php

namespace App\Controller;

use App\Model\HelloWorld;
use PSX\Http\Exception\NotImplementedException;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
class HelloController extends HelloControllerBase
{
    protected function getMessage(): HelloWorld
    {
        // @TODO implement business logic
        throw new NotImplementedException('Not implemented');
    }
}
CODE],
            ['src/Controller/HelloControllerBase.php', 'generated', <<<'CODE'
<?php

namespace App\Controller;

use App\Model\HelloWorld;
use PSX\Api\Attribute\OperationId;
use PSX\Api\Attribute\StatusCode;
use Symfony\Component\Routing\Attribute\Route;

abstract class HelloControllerBase
{
    #[Route('/hello/world', name: 'hello.getMessage', methods: ['GET'])]
    #[OperationId('hello.getMessage')]
    #[StatusCode(200)]
    public function handleGetMessage(): HelloWorld
    {
        return $this->getMessage();
    }

    /**
     * GET /hello/world
     *
     * Returns a hello world message
     */
    abstract protected function getMessage(): HelloWorld;
}
CODE],
        ],
    ],
    'python' => [
        'name' => 'Python',
        'client' => [
            ['main.py', 'your code', <<<'CODE'
import sdkgen

from sdk.client import Client

client = Client('http://127.0.0.1:8080', sdkgen.Anonymous())

response = client.hello().get_message()

print(response.message)
CODE],
        ],
        'server' => [
            ['controllers/hello.py', 'your code', <<<'CODE'
from __future__ import annotations

from fastapi import HTTPException

from controllers.hello_gen import AbstractHelloController
from models.hello_world import HelloWorld


class HelloController(AbstractHelloController):
    """Contains the business logic of the operations."""

    async def get_message(self) -> HelloWorld:
        # @TODO implement method
        raise HTTPException(status_code=501, detail="Not Implemented")
CODE],
            ['controllers/hello_gen.py', 'generated', <<<'CODE'
from __future__ import annotations

from abc import ABC, abstractmethod

from fastapi import APIRouter

from models.hello_world import HelloWorld


class AbstractHelloController(ABC):
    """Contains all operations of the controller."""

    @abstractmethod
    async def get_message(self) -> HelloWorld:
        """GET /hello/world

        Returns a hello world message
        """


def create_router(controller: AbstractHelloController) -> APIRouter:
    """Connects the operations of the controller to a router."""
    router = APIRouter(tags=["hello"])

    @router.get(
        "/hello/world",
        status_code=200,
        response_model_exclude_none=True,
        name="get_message",
        operation_id="hello.getMessage",
    )
    async def handle_get_message() -> HelloWorld:
        """Returns a hello world message"""

        return await controller.get_message()

    return router
CODE],
        ],
    ],
    'csharp' => [
        'name' => 'C#',
        'client' => [
            ['Program.cs', 'your code', <<<'CODE'
using Sdkgen.Client.Credentials;

var client = new Client("http://127.0.0.1:8080", new Anonymous());

var response = await client.Hello().GetMessage();

Console.WriteLine(response.Message);
CODE],
        ],
        'server' => [
            ['Controllers/HelloController.cs', 'your code', <<<'CODE'
using System.Threading;
using System.Threading.Tasks;
using Microsoft.AspNetCore.Http;
using Microsoft.AspNetCore.Mvc;
using Models;

namespace Controllers;

public class HelloController : HelloControllerBase
{
    protected override Task<ActionResult<HelloWorld>> GetMessageAsync(CancellationToken cancellationToken)
    {
        // @TODO implement business logic
        return Task.FromResult<ActionResult<HelloWorld>>(StatusCode(StatusCodes.Status501NotImplemented));
    }
}
CODE],
            ['Controllers/HelloControllerBase.cs', 'generated', <<<'CODE'
using System.Threading;
using System.Threading.Tasks;
using Microsoft.AspNetCore.Http;
using Microsoft.AspNetCore.Mvc;
using Models;

namespace Controllers;

[ApiController]
public abstract class HelloControllerBase : ControllerBase
{
    [HttpGet("hello/world")]
    [ProducesResponseType<HelloWorld>(200)]
    public Task<ActionResult<HelloWorld>> HandleGetMessage(CancellationToken cancellationToken) =>
        GetMessageAsync(cancellationToken);

    /// <summary>
    /// GET /hello/world
    ///
    /// Returns a hello world message
    ///
    /// Responds with status code 200.
    /// </summary>
    protected abstract Task<ActionResult<HelloWorld>> GetMessageAsync(CancellationToken cancellationToken);
}
CODE],
        ],
    ],
    'java' => [
        'name' => 'Java',
        'client' => [
            ['Main.java', 'your code', <<<'CODE'
import app.sdkgen.client.Credentials.Anonymous;

public class Main {
    public static void main(String[] args) throws Exception {
        Client client = new Client("http://127.0.0.1:8080", new Anonymous());

        HelloWorld response = client.hello().getMessage();

        System.out.println(response.getMessage());
    }
}
CODE],
        ],
        'server' => [
            ['src/main/java/app/controller/HelloController.java', 'your code', <<<'CODE'
package app.controller;

import app.model.HelloWorld;
import org.springframework.http.HttpStatus;
import org.springframework.web.bind.annotation.RestController;
import org.springframework.web.server.ResponseStatusException;

@RestController
public class HelloController extends HelloControllerBase {
    @Override
    protected HelloWorld getMessage() {
        // @TODO implement business logic
        throw new ResponseStatusException(HttpStatus.NOT_IMPLEMENTED);
    }
}
CODE],
            ['src/main/java/app/controller/HelloControllerBase.java', 'generated', <<<'CODE'
package app.controller;

import app.model.HelloWorld;
import org.springframework.http.HttpStatus;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.ResponseStatus;

public abstract class HelloControllerBase {
    @GetMapping("/hello/world")
    @ResponseStatus(HttpStatus.OK)
    public HelloWorld handleGetMessage() {
        return getMessage();
    }

    /**
     * GET /hello/world
     *
     * Returns a hello world message
     */
    protected abstract HelloWorld getMessage();
}
CODE],
        ],
    ],
    'go' => [
        'name' => 'Go',
        'client' => [
            ['main.go', 'your code', <<<'CODE'
package main

import (
    "fmt"
    "log"

    "client/sdk"
    "github.com/apioo/sdkgen-go/v2"
)

func main() {
    client, err := sdk.NewClient("http://127.0.0.1:8080", sdkgen.Anonymous{})
    if err != nil {
        log.Fatal(err)
    }

    response, err := client.Hello().GetMessage()
    if err != nil {
        log.Fatal(err)
    }

    if response.Message != nil {
        fmt.Println(*response.Message)
    }
}
CODE],
        ],
        'server' => [
            ['controllers/hello.go', 'your code', <<<'CODE'
package controllers

import (
	"context"

	"server/internal/httpx"
	"server/models"
)

// Hello contains the business logic of the operations, every method handles one operation
type Hello struct {
}

// the compiler reports every operation which is not yet implemented, i.e. after the specification has changed
var _ HelloServer = (*Hello)(nil)

// GetMessage handles GET /hello/world
//
// Returns a hello world message
func (c *Hello) GetMessage(ctx context.Context) (*models.HelloWorld, error) {
	// @TODO implement method
	return nil, httpx.ErrNotImplemented
}
CODE],
            ['controllers/hello_gen.go', 'generated', <<<'CODE'
package controllers

import (
	"context"
	"net/http"

	"server/internal/httpx"
	"server/models"
)

// HelloServer contains all operations, it is implemented by the Hello controller
type HelloServer interface {
	// GetMessage handles GET /hello/world
	//
	// Returns a hello world message
	GetMessage(ctx context.Context) (*models.HelloWorld, error)
}

// RegisterHello connects the operations of the HelloServer to the provided mux
func RegisterHello(mux *http.ServeMux, c HelloServer) {
	mux.HandleFunc("GET /hello/world", func(w http.ResponseWriter, r *http.Request) {
		result, err := c.GetMessage(r.Context())
		if err != nil {
			httpx.WriteError(w, r, err)
			return
		}
		httpx.WriteJSON(w, r, http.StatusOK, result)
	})
}
CODE],
        ],
    ],
    'rust' => [
        'name' => 'Rust',
        'client' => [
            ['main.rs', 'your code', <<<'CODE'
mod sdk;

use sdk::Client;

#[tokio::main]
async fn main() -> Result<(), Box<dyn std::error::Error>> {
    let client = Client::new("http://127.0.0.1:8080", sdkgen::Credentials::Anonymous)?;

    let response = client.hello().get_message().await?;

    println!("{}", response.message.unwrap_or_default());

    Ok(())
}
CODE],
        ],
        'server' => [
            ['src/controllers/hello.rs', 'your code', <<<'CODE'
use crate::controllers::hello_gen::Controller;
use crate::error::ApiError;
use crate::models::hello_world::HelloWorld;

/// Contains the business logic of the operations, add the dependencies which you need as fields
#[derive(Debug, Default)]
pub struct HelloController {}

impl Controller for HelloController {
    async fn get_message(&self) -> Result<HelloWorld, ApiError> {
        // @TODO implement method
        Err(ApiError::not_implemented())
    }
}
CODE],
            ['src/controllers/hello_gen.rs', 'generated', <<<'CODE'
use crate::error::ApiError;
use crate::models::hello_world::HelloWorld;
use axum::Router;
use axum::extract::State;
use axum::http::StatusCode;
use axum::response::IntoResponse;
use axum::routing;
use std::future::Future;
use std::sync::Arc;

/// Contains all operations, it is implemented by the `HelloController` struct
pub trait Controller: Send + Sync + 'static {
    /// GET /hello/world
    ///
    /// Returns a hello world message
    fn get_message(&self) -> impl Future<Output = Result<HelloWorld, ApiError>> + Send;
}

/// Connects the operations of the controller to a router
pub fn router<S: Controller>(service: Arc<S>) -> Router {
    Router::new()
        .route("/hello/world", routing::get(handle_get_message::<S>))
        .with_state(service)
}

async fn handle_get_message<S: Controller>(
    State(service): State<Arc<S>>,
) -> Result<impl IntoResponse, ApiError> {
    let result = service.get_message().await?;
    Ok((StatusCode::OK, axum::Json(result)))
}
CODE],
        ],
    ],
];
?>

<section class="section site-section">
  <div class="container">
    <h1 class="title">Integration</h1>
    <p class="mb-5 site-narrow">Explore how TypeAPI transforms your specifications into production-ready code. These examples demonstrate the clean, type-safe client SDKs and server stubs generated for every major ecosystem, giving you a first-hand look at the developer experience.</p>
    <p class="mb-4 site-narrow">All examples on this page are based on the following specification. The <a href="https://sdkgen.app/">SDKgen</a> code generator turns it into a client SDK and a server stub. On the server you only implement your business logic, the generated files take care of the routing.</p>
    <div class="site-narrow">
      <figure class="code-file">
        <figcaption><span>typeapi.json</span></figcaption>
        <pre><code class="language-json"><?php echo htmlspecialchars($specification); ?></code></pre>
      </figure>
    </div>
  </div>
</section>

<section class="section site-section">
  <div class="container" data-tabs>
    <div class="tabs is-boxed">
      <ul>
<?php foreach ($languages as $key => $language): ?>
        <li<?php echo $key === array_key_first($languages) ? ' class="is-active"' : ''; ?>><a href="#<?php echo $key; ?>" data-tab="<?php echo $key; ?>"><?php echo $language['name']; ?></a></li>
<?php endforeach; ?>
      </ul>
    </div>

<?php foreach ($languages as $key => $language): ?>
    <div class="columns<?php echo $key === array_key_first($languages) ? '' : ' is-hidden'; ?>" data-pane="<?php echo $key; ?>">
<?php foreach (['client' => 'Client SDK', 'server' => 'Server Stub'] as $side => $label): ?>
      <div class="column">
        <h2 class="title is-5"><?php echo $label; ?></h2>
<?php foreach ($language[$side] as [$file, $origin, $code]): ?>
        <figure class="code-file is-auto mb-4">
          <figcaption><span><?php echo $file; ?></span><span><?php echo $origin; ?></span></figcaption>
          <pre><code class="language-<?php echo $key; ?>"><?php echo htmlspecialchars($code); ?></code></pre>
        </figure>
<?php endforeach; ?>
      </div>
<?php endforeach; ?>
    </div>
<?php endforeach; ?>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
