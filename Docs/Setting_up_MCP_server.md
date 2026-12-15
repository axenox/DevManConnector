# How to set up DevMan MCP server

The DevMan MCP server lets an AI assistant in your IDE work with DevMan tickets.
It runs in your local Power UI installation and calls DevMan through the
DevManConnector connection.

## 1. Create a token for your own DevMan user

For IDE use, use **your own DevMan account**, not an agent's account. Ticket
changes and comments should be recorded under your name.

1. Log in to the DevMan installation you want to connect to.
2. Open **Administration > Users**, edit your user, and open **API Keys**.
   Ask an administrator if you do not have access.
3. Add a key with a name such as `IDE MCP`, and set an appropriate expiry date.
4. Copy the **Generated key** before closing the dialog and keep it securely.

This token authenticates requests to **DevMan**. It is not a token for starting
the local MCP server.

## 2. Configure access to DevMan

Follow the [connection and data source setup](Setting_up_AI_agents.md#2-create-the-connection).
Use your personal token instead of an agent token.

If the connection is also used by other people or agents, do not replace its
shared token with yours. Instead:

1. Keep only `url` and `swagger_url` in the shared connection configuration.
2. Select the connection in **Administration > Connections** and choose
   **Add credentials**.
3. Create a private credential set for your local Power UI user with this
   configuration:

   ```json
   {
     "url": "<YOUR_DEVMAN_URL>/api/dataflow/tickets/3/",
     "swagger_url": "<YOUR_DEVMAN_URL>/api/dataflow/tickets/3/openapi.json",
     "headers": {
       "X-API-KEY": "<YOUR_DEVMAN_API_TOKEN>"
     }
   }
   ```

The local MCP process authenticates to Power UI as the operating-system user
running PHP. Make sure the credential set belongs to that Power UI user.
Your browser login does not choose the user for the MCP process.

## 3. Register the MCP server in your IDE

In **Administration > AI > MCP Servers**, check that **DevMan MCP Server** has
an enabled version. Its fully qualified alias is:

```text
axenox.DevManConnector.devman_mcp_server
```

Follow the GenAI guide for
[registering an MCP server in VS Code or PhpStorm](https://github.com/axenox/GenAI/blob/1.x-dev/Docs/MCP/Using_CLI_MCP_servers.md).
Use the DevMan alias above instead of the example endpoint alias in that guide.
Use the PHP executable and installation paths from your own machine.

The IDE starts a local PHP process over **stdio**. Do not enter the DevMan API
URL as the MCP server address or put your DevMan token in the IDE launch command.

## 4. Try a read-only request

Start the server in your IDE and ask the assistant to read a ticket you can
access. Approve the tool call if prompted, then expand its result to confirm
that it returned data from DevMan.

If the server starts but the request fails, check the DevMan connection, token,
and user permissions. If the server does not start or its tools are missing,
use the troubleshooting section in the GenAI guide.