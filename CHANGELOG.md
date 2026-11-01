# Changelog

Each release of this SDK is built from one Uru release and carries a client for each API major version that release serves.

## 0.6.0

Built from the Uru 0.6 release line.

Supports: Uru 0.6.x.

### API changes since 0.6.0-rc.1

#### GET /backups
- added the optional property `data/items/prefix` to the response with the `200` status
- added the optional property `data/items/storage_endpoint_id` to the response with the `200` status

#### GET /backups/{bid}
- added the optional property `data/prefix` to the response with the `200` status
- added the optional property `data/storage_endpoint_id` to the response with the `200` status

#### POST /clusters
- endpoint added

#### DELETE /clusters/{id}
- endpoint added

#### PATCH /clusters/{id}
- added the new optional request property `description`

#### POST /clusters/{id}/san/luns/{wwid}/wipe
- endpoint added

#### GET /datastores
- added the optional property `data/items/cluster_ids` to the response with the `200` status
- added the optional property `data/items/other_cluster_count` to the response with the `200` status

#### POST /datastores
- added the new optional request property `cluster_ids`
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### GET /datastores/{id}
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### PATCH /datastores/{id}
- added the new optional request property `cluster_ids`
- added the non-success response with the status `409`
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### PATCH /datastores/{id}/folder
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### PATCH /datastores/{id}/name
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### POST /install-media/answer-file
- added the new optional request property `oneOf[#/components/schemas/AnswerFileRequest]/setup_key/cluster_id`
- added the optional property `data/setup_key/cluster_id` to the response with the `200` status

#### GET /networks
- added the optional property `data/items/cluster_ids` to the response with the `200` status
- added the optional property `data/items/cluster_uplinks` to the response with the `200` status
- added the optional property `data/items/other_cluster_count` to the response with the `200` status

#### POST /networks
- added the new optional request property `cluster_ids`
- added the new optional request property `cluster_uplinks`
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/cluster_uplinks` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### GET /networks/{id}
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/cluster_uplinks` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### PATCH /networks/{id}
- added the new optional request property `cluster_ids`
- added the new optional request property `cluster_uplinks`
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/cluster_uplinks` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### GET /nodes
- removed the optional property `data/items/support` from the response with the `200` status

#### GET /nodes/{id}
- removed the optional property `data/support` from the response with the `200` status

#### GET /nodes/{id}/support
- added the non-success response with the status `409`
- added the optional property `data/company` to the response with the `200` status
- added the optional property `data/error` to the response with the `200` status
- added the optional property `data/events/items/request/accept_by` to the response with the `200` status
- added the optional property `data/events/items/request/duration_seconds` to the response with the `200` status
- added the optional property `data/metallo_connected` to the response with the `200` status
- added the optional property `data/pending` to the response with the `200` status
- removed the optional property `data/current` from the response with the `200` status
- removed the optional property `data/events/items/received_at` from the response with the `200` status
- removed the optional property `data/events/items/request/accepted_at` from the response with the `200` status
- removed the optional property `data/events/items/request/connections` from the response with the `200` status
- removed the optional property `data/events/items/request/granted_until` from the response with the `200` status
- removed the optional property `data/reported_at` from the response with the `200` status

#### POST /nodes/{id}/support/close
- endpoint added

#### POST /nodes/{id}/support/open
- endpoint added

#### POST /nodes/{id}/support/password-key
- endpoint added

#### POST /nodes/{id}/support/requests/{rid}/accept
- endpoint added

#### POST /nodes/{id}/support/requests/{rid}/decline
- endpoint added

#### POST /nodes/{id}/support/requests/{rid}/end
- endpoint added

#### POST /reserved-ips
- added the new optional request property `cluster_id`

#### GET /setup-tokens
- added the optional property `data/items/cluster_id` to the response with the `200` status

#### POST /setup-tokens
- added the new optional request property `oneOf[#/components/schemas/CreateSetupTokenRequest]/cluster_id`
- added the optional property `data/cluster_id` to the response with the `200` status

#### GET /storage-endpoints
- endpoint added

#### POST /storage-endpoints
- endpoint added

#### GET /storage-endpoints/names
- endpoint added

#### DELETE /storage-endpoints/{id}
- endpoint added

#### GET /storage-endpoints/{id}
- endpoint added

#### PUT /storage-endpoints/{id}
- endpoint added

#### POST /storage-endpoints/{id}/test
- endpoint added

#### POST /storage-endpoints/{id}/test-location
- endpoint added

#### GET /uplinks
- added the new optional `query` request parameter `cluster_id`
- added the non-success response with the status `400`

#### GET /vms/{id}/backups
- added the optional property `data/items/prefix` to the response with the `200` status
- added the optional property `data/items/storage_endpoint_id` to the response with the `200` status

#### POST /vms/{id}/backups
- added the new optional request property `prefix`
- added the new optional request property `storage_endpoint_id`
- the request property `datastore_id` became optional

## Components
- removed the schema `NodeSupportSummary`

## 0.6.0-rc.4

Built from the Uru 0.6 release line.

Supports: Uru 0.6.x.

### API changes since 0.6.0-rc.3

No API changes.

## 0.6.0-rc.3

Built from the Uru 0.6 release line.

Supports: Uru 0.6.x.

### API changes since 0.6.0-rc.2

#### POST /install-media/answer-file
- added the new optional request property `oneOf[#/components/schemas/AnswerFileRequest]/setup_key/cluster_id`
- added the optional property `data/setup_key/cluster_id` to the response with the `200` status

#### GET /setup-tokens
- added the optional property `data/items/cluster_id` to the response with the `200` status

#### POST /setup-tokens
- added the new optional request property `oneOf[#/components/schemas/CreateSetupTokenRequest]/cluster_id`
- added the optional property `data/cluster_id` to the response with the `200` status

#### GET /storage-endpoints
- endpoint added

#### POST /storage-endpoints
- endpoint added

#### DELETE /storage-endpoints/{id}
- endpoint added

#### GET /storage-endpoints/{id}
- endpoint added

#### PUT /storage-endpoints/{id}
- endpoint added

#### POST /storage-endpoints/{id}/test
- endpoint added

#### GET /uplinks
- added the new optional `query` request parameter `cluster_id`
- added the non-success response with the status `400`

## 0.6.0-rc.2

Built from the Uru 0.6 release line.

Supports: Uru 0.6.x.

### API changes since 0.6.0-rc.1

#### POST /clusters
- endpoint added

#### DELETE /clusters/{id}
- endpoint added

#### PATCH /clusters/{id}
- added the new optional request property `description`

#### GET /nodes
- removed the optional property `data/items/support` from the response with the `200` status

#### GET /nodes/{id}
- removed the optional property `data/support` from the response with the `200` status

#### GET /nodes/{id}/support
- added the non-success response with the status `409`
- added the optional property `data/company` to the response with the `200` status
- added the optional property `data/error` to the response with the `200` status
- added the optional property `data/events/items/request/accept_by` to the response with the `200` status
- added the optional property `data/events/items/request/duration_seconds` to the response with the `200` status
- added the optional property `data/metallo_connected` to the response with the `200` status
- added the optional property `data/pending` to the response with the `200` status
- removed the optional property `data/current` from the response with the `200` status
- removed the optional property `data/events/items/received_at` from the response with the `200` status
- removed the optional property `data/events/items/request/accepted_at` from the response with the `200` status
- removed the optional property `data/events/items/request/connections` from the response with the `200` status
- removed the optional property `data/events/items/request/granted_until` from the response with the `200` status
- removed the optional property `data/reported_at` from the response with the `200` status

#### POST /nodes/{id}/support/close
- endpoint added

#### POST /nodes/{id}/support/open
- endpoint added

#### POST /nodes/{id}/support/password-key
- endpoint added

#### POST /nodes/{id}/support/requests/{rid}/accept
- endpoint added

#### POST /nodes/{id}/support/requests/{rid}/decline
- endpoint added

#### POST /nodes/{id}/support/requests/{rid}/end
- endpoint added

## Components
- removed the schema `NodeSupportSummary`

## 0.6.0-rc.1

Built from the Uru 0.6 release line.

Supports: Uru 0.6.x.

### API changes

First release of this SDK.
