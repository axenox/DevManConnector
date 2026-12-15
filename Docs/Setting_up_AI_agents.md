# How to set up DevMan AI agents

These steps let an AI agent read and update tickets in a DevMan installation.
You need administrator access to DevMan and to the Power UI installation running
the agent. The latter must have the DevManConnector and GenAI apps installed.

## 1. Create a DevMan user for each agent

Do this **on the DevMan installation you want to connect to**:

1. Open **Administration > Users** and create a separate user for each agent,
   for example `ai_ticket_assistant`. Use a clear display name so people can
   recognize the agent's ticket changes and comments.
2. Give the user only the roles and project access the agent needs.
3. Edit the user, open **API Keys**, and add a key. Give it a meaningful name
   and set an expiry date according to your security policy.
4. Copy the **Generated key** before closing the dialog and save it securely.
   This is the API token used in the connection below.

Do not share one DevMan user between all agents. Separate users make it possible
to identify who made a change and to revoke one agent's access independently.

## 2. Create the connection

Do this **on the Power UI installation running the agent**, not on DevMan:

1. Open **Administration > Connections** and create a connection.
2. Give it a recognizable name and alias, for example `devman_api`.
3. Select the **HttpConnector** connector
   (`exface/urldataconnector/DataConnectors/HttpConnector.php`).
4. Enter the connection configuration and save.

The following example is based on the local connection `devman_api_aka`.
Its real token has been replaced with a placeholder:

```json
{
  "url": "https://powerui.accenture.com/devman/api/dataflow/tickets/3/",
  "swagger_url": "https://powerui.accenture.com/devman/api/dataflow/tickets/3/openapi.json",
  "headers": {
    "X-API-KEY": "<DEVMAN_API_TOKEN>"
  }
}
```

Replace `<DEVMAN_API_TOKEN>` with the agent user's generated key. For another
DevMan installation, replace the installation URL in **both** addresses. Keep
the trailing slash in `url`. The `swagger_url` tells the agent which API
operations are available.

Treat the token like a password. Do not put real tokens into documentation,
chat prompts, or version-controlled files.

## 3. Assign the connection to the DevMan data source

1. Open **Administration > Data Sources**.
2. Edit **DevMan Ticket API**
   (`axenox.DevManConnector.DEVMAN_TICKET_API`).
3. Select the connection you created as its connection and save.

The DevMan tools use this data source to find the connection. Creating a
connection alone is not enough.

**Important:** a token in the connection configuration is shared by everyone
using that connection. Merely creating several connections does not make each
agent use its own token. When agents need separate identities, leave the
`headers` block out of the shared connection and store it in separate
**credential sets** for the Power UI users running those agents. Assign each
credential set only to the appropriate user. Agents running as the same Power UI
user will not automatically receive different credentials.

## 4. Check the connection

Ask the agent to read an existing ticket it is allowed to see. Confirm that a
DevMan tool call actually runs and returns the ticket. An authentication error
usually means the token is wrong or expired; an access-denied error can also
mean the DevMan user is missing a role or project permission.

To use DevMan from an IDE under your own identity, follow
[How to set up DevMan MCP server](Setting_up_MCP_server.md).