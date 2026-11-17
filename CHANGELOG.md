# Changelog

Each release of this SDK is built from one Uru release and carries a client for each API major version that release serves.

## 0.6.0-rc.5

Built from the Uru 0.6 release line.

Supports: Uru 0.6.x.

### Deprecations

- `POST /users`: request property `password` deprecated
- `PUT /users/{id}/password`: endpoint deprecated
- `PUT /users/{id}/password`: request property `password` deprecated

### API changes since 0.6.0-rc.4

#### GET /audit
- added the new optional `query` request parameter `cluster_id`
- added the non-success response with the status `400`
- added the optional property `data/entries/items/cluster_id` to the response with the `200` status

#### GET /backups
- added the optional property `data/items/prefix` to the response with the `200` status
- added the optional property `data/items/storage_endpoint_id` to the response with the `200` status

#### GET /backups/{bid}
- added the optional property `data/prefix` to the response with the `200` status
- added the optional property `data/storage_endpoint_id` to the response with the `200` status

#### GET /clusters
- removed the non-success response with the status `403`
- added the optional property `data/items/access` to the response with the `200` status

#### POST /clusters
- added the optional property `data/access` to the response with the `200` status

#### GET /clusters/summary
- endpoint added

#### GET /clusters/{id}
- added the optional property `data/access` to the response with the `200` status

#### PATCH /clusters/{id}
- added the optional property `data/access` to the response with the `200` status

#### GET /clusters/{id}/cpu-baselines
- endpoint added

#### POST /clusters/{id}/iscsi/rescan
- endpoint added

#### GET /clusters/{id}/iscsi/targets
- added the optional property `data/items/nodes/items/errors` to the response with the `200` status

#### POST /clusters/{id}/iscsi/targets
- added the optional property `data/nodes/items/errors` to the response with the `200` status

#### POST /clusters/{id}/san/luns/{wwid}/wipe
- endpoint added

#### GET /clusters/{id}/settings
- added the optional property `data/cpu_baseline` to the response with the `200` status

#### PUT /clusters/{id}/settings
- added the new optional request property `oneOf[#/components/schemas/UpdateClusterSettingsRequest]/cpu_baseline`
- added the non-success response with the status `409`
- added the optional property `data/cpu_baseline` to the response with the `200` status

#### GET /clusters/{id}/vms/usage
- added the new enum value `at_cpu_limit` to the `query` request parameter `include`
- added the optional property `data/at_cpu_limit_vms` to the response with the `200` status
- added the optional property `data/thresholds/at_cpu_limit_ratio` to the response with the `200` status
- added the optional property `data/vms/items/at_cpu_limit` to the response with the `200` status
- added the optional property `data/vms/items/cpu_limit_mhz` to the response with the `200` status
- added the optional property `data/vms/items/cpu_limit_ratio` to the response with the `200` status

#### GET /datastores
- added the new optional `query` request parameter `cluster_id`
- added the non-success response with the status `400`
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

#### GET /datastores/{id}/usage
- endpoint added

#### GET /folders
- :warning: deleted the `query` request parameter `cluster_id`
- added the optional property `data/items/access` to the response with the `200` status
- removed the optional property `data/items/cluster_id` from the response with the `200` status

#### POST /folders
- :warning: removed the request property `cluster_id`
- added the optional property `data/access` to the response with the `200` status
- removed the optional property `data/cluster_id` from the response with the `200` status

#### GET /folders/tree
- :warning: deleted the `query` request parameter `cluster_id`
- added the optional property `data/items/access` to the response with the `200` status
- removed the optional property `data/items/cluster_id` from the response with the `200` status

#### GET /folders/{id}
- added the optional property `data/access` to the response with the `200` status
- removed the optional property `data/cluster_id` from the response with the `200` status

#### PATCH /folders/{id}
- added the optional property `data/access` to the response with the `200` status
- removed the optional property `data/cluster_id` from the response with the `200` status

#### GET /folders/{id}/ancestors
- added the optional property `data/items/access` to the response with the `200` status
- removed the optional property `data/items/cluster_id` from the response with the `200` status

#### PATCH /folders/{id}/parent
- added the optional property `data/access` to the response with the `200` status
- removed the optional property `data/cluster_id` from the response with the `200` status

#### GET /groups/{id}
- endpoint added

#### PATCH /groups/{id}
- endpoint added

#### GET /groups/{id}/members
- endpoint added

#### GET /identity-providers
- :warning: added the new `active_directory` enum value to the `data/items/provider_type` response property for the response status `200`
- :warning: added the new `ldap` enum value to the `data/items/provider_type` response property for the response status `200`
- added the optional property `data/items/config/bind_dn` to the response with the `200` status
- added the optional property `data/items/config/ca_cert` to the response with the `200` status
- added the optional property `data/items/config/email_attr` to the response with the `200` status
- added the optional property `data/items/config/group_base_dn` to the response with the `200` status
- added the optional property `data/items/config/group_filter` to the response with the `200` status
- added the optional property `data/items/config/group_member_attr` to the response with the `200` status
- added the optional property `data/items/config/groups_claim` to the response with the `200` status
- added the optional property `data/items/config/host` to the response with the `200` status
- added the optional property `data/items/config/insecure_skip_verify` to the response with the `200` status
- added the optional property `data/items/config/security` to the response with the `200` status
- added the optional property `data/items/config/user_base_dn` to the response with the `200` status
- added the optional property `data/items/config/user_filter` to the response with the `200` status
- added the optional property `data/items/config/username_attr` to the response with the `200` status

#### POST /identity-providers
- :warning: added the new `active_directory` enum value to the `data/provider_type` response property for the response status `200`
- :warning: added the new `ldap` enum value to the `data/provider_type` response property for the response status `200`
- added the new optional request property `config/bind_dn`
- added the new optional request property `config/ca_cert`
- added the new optional request property `config/email_attr`
- added the new optional request property `config/group_base_dn`
- added the new optional request property `config/group_filter`
- added the new optional request property `config/group_member_attr`
- added the new optional request property `config/groups_claim`
- added the new optional request property `config/host`
- added the new optional request property `config/insecure_skip_verify`
- added the new optional request property `config/security`
- added the new optional request property `config/user_base_dn`
- added the new optional request property `config/user_filter`
- added the new optional request property `config/username_attr`
- the request property `client_id` became optional
- the request property `client_secret` became optional
- added the new `active_directory` enum value to the request property `provider_type`
- added the new `ldap` enum value to the request property `provider_type`
- added the optional property `data/config/bind_dn` to the response with the `200` status
- added the optional property `data/config/ca_cert` to the response with the `200` status
- added the optional property `data/config/email_attr` to the response with the `200` status
- added the optional property `data/config/group_base_dn` to the response with the `200` status
- added the optional property `data/config/group_filter` to the response with the `200` status
- added the optional property `data/config/group_member_attr` to the response with the `200` status
- added the optional property `data/config/groups_claim` to the response with the `200` status
- added the optional property `data/config/host` to the response with the `200` status
- added the optional property `data/config/insecure_skip_verify` to the response with the `200` status
- added the optional property `data/config/security` to the response with the `200` status
- added the optional property `data/config/user_base_dn` to the response with the `200` status
- added the optional property `data/config/user_filter` to the response with the `200` status
- added the optional property `data/config/username_attr` to the response with the `200` status

#### GET /identity-providers/{id}
- :warning: added the new `active_directory` enum value to the `data/provider_type` response property for the response status `200`
- :warning: added the new `ldap` enum value to the `data/provider_type` response property for the response status `200`
- added the optional property `data/config/bind_dn` to the response with the `200` status
- added the optional property `data/config/ca_cert` to the response with the `200` status
- added the optional property `data/config/email_attr` to the response with the `200` status
- added the optional property `data/config/group_base_dn` to the response with the `200` status
- added the optional property `data/config/group_filter` to the response with the `200` status
- added the optional property `data/config/group_member_attr` to the response with the `200` status
- added the optional property `data/config/groups_claim` to the response with the `200` status
- added the optional property `data/config/host` to the response with the `200` status
- added the optional property `data/config/insecure_skip_verify` to the response with the `200` status
- added the optional property `data/config/security` to the response with the `200` status
- added the optional property `data/config/user_base_dn` to the response with the `200` status
- added the optional property `data/config/user_filter` to the response with the `200` status
- added the optional property `data/config/username_attr` to the response with the `200` status

#### PATCH /identity-providers/{id}
- :warning: added the new `active_directory` enum value to the `data/provider_type` response property for the response status `200`
- :warning: added the new `ldap` enum value to the `data/provider_type` response property for the response status `200`
- added the new optional request property `config/bind_dn`
- added the new optional request property `config/ca_cert`
- added the new optional request property `config/email_attr`
- added the new optional request property `config/group_base_dn`
- added the new optional request property `config/group_filter`
- added the new optional request property `config/group_member_attr`
- added the new optional request property `config/groups_claim`
- added the new optional request property `config/host`
- added the new optional request property `config/insecure_skip_verify`
- added the new optional request property `config/security`
- added the new optional request property `config/user_base_dn`
- added the new optional request property `config/user_filter`
- added the new optional request property `config/username_attr`
- the request property `client_id` became optional
- added the optional property `data/config/bind_dn` to the response with the `200` status
- added the optional property `data/config/ca_cert` to the response with the `200` status
- added the optional property `data/config/email_attr` to the response with the `200` status
- added the optional property `data/config/group_base_dn` to the response with the `200` status
- added the optional property `data/config/group_filter` to the response with the `200` status
- added the optional property `data/config/group_member_attr` to the response with the `200` status
- added the optional property `data/config/groups_claim` to the response with the `200` status
- added the optional property `data/config/host` to the response with the `200` status
- added the optional property `data/config/insecure_skip_verify` to the response with the `200` status
- added the optional property `data/config/security` to the response with the `200` status
- added the optional property `data/config/user_base_dn` to the response with the `200` status
- added the optional property `data/config/user_filter` to the response with the `200` status
- added the optional property `data/config/username_attr` to the response with the `200` status

#### POST /identity-providers/{id}/disable
- :warning: added the new `active_directory` enum value to the `data/provider_type` response property for the response status `200`
- :warning: added the new `ldap` enum value to the `data/provider_type` response property for the response status `200`
- added the optional property `data/config/bind_dn` to the response with the `200` status
- added the optional property `data/config/ca_cert` to the response with the `200` status
- added the optional property `data/config/email_attr` to the response with the `200` status
- added the optional property `data/config/group_base_dn` to the response with the `200` status
- added the optional property `data/config/group_filter` to the response with the `200` status
- added the optional property `data/config/group_member_attr` to the response with the `200` status
- added the optional property `data/config/groups_claim` to the response with the `200` status
- added the optional property `data/config/host` to the response with the `200` status
- added the optional property `data/config/insecure_skip_verify` to the response with the `200` status
- added the optional property `data/config/security` to the response with the `200` status
- added the optional property `data/config/user_base_dn` to the response with the `200` status
- added the optional property `data/config/user_filter` to the response with the `200` status
- added the optional property `data/config/username_attr` to the response with the `200` status

#### POST /identity-providers/{id}/enable
- :warning: added the new `active_directory` enum value to the `data/provider_type` response property for the response status `200`
- :warning: added the new `ldap` enum value to the `data/provider_type` response property for the response status `200`
- added the optional property `data/config/bind_dn` to the response with the `200` status
- added the optional property `data/config/ca_cert` to the response with the `200` status
- added the optional property `data/config/email_attr` to the response with the `200` status
- added the optional property `data/config/group_base_dn` to the response with the `200` status
- added the optional property `data/config/group_filter` to the response with the `200` status
- added the optional property `data/config/group_member_attr` to the response with the `200` status
- added the optional property `data/config/groups_claim` to the response with the `200` status
- added the optional property `data/config/host` to the response with the `200` status
- added the optional property `data/config/insecure_skip_verify` to the response with the `200` status
- added the optional property `data/config/security` to the response with the `200` status
- added the optional property `data/config/user_base_dn` to the response with the `200` status
- added the optional property `data/config/user_filter` to the response with the `200` status
- added the optional property `data/config/username_attr` to the response with the `200` status

#### GET /identity-providers/{id}/groups
- endpoint added

#### POST /identity-providers/{id}/groups
- endpoint added

#### GET /iscsi/targets/{id}
- added the optional property `data/nodes/items/errors` to the response with the `200` status

#### PUT /iscsi/targets/{id}
- added the optional property `data/nodes/items/errors` to the response with the `200` status

#### GET /license
- added the optional property `data/installation_id` to the response with the `200` status

#### PUT /license
- added the optional property `data/installation_id` to the response with the `200` status

#### GET /me/permissions
- api tag `access` added
- api tag `bindings` removed
- added the optional property `data/fleet_admin` to the response with the `200` status
- added the optional property `data/permissions` to the response with the `200` status
- removed the optional property `data/scopes` from the response with the `200` status

#### POST /me/privileges
- endpoint added

#### GET /metallo-reporting
- endpoint added

#### PUT /metallo-reporting
- endpoint added

#### GET /metallo-reporting/export
- endpoint added

#### GET /metallo-reporting/preview
- endpoint added

#### GET /networks
- added the optional property `data/items/cluster_ids` to the response with the `200` status
- added the optional property `data/items/cluster_uplinks` to the response with the `200` status
- added the optional property `data/items/other_cluster_count` to the response with the `200` status
- added the optional property `data/items/outbound/cluster_external_ips` to the response with the `200` status

#### POST /networks
- added the new optional request property `cluster_ids`
- added the new optional request property `cluster_uplinks`
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/cluster_uplinks` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status
- added the optional property `data/outbound/cluster_external_ips` to the response with the `200` status

#### GET /networks/{id}
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/cluster_uplinks` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status
- added the optional property `data/outbound/cluster_external_ips` to the response with the `200` status

#### PATCH /networks/{id}
- added the new optional request property `cluster_ids`
- added the new optional request property `cluster_uplinks`
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/cluster_uplinks` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status
- added the optional property `data/outbound/cluster_external_ips` to the response with the `200` status

#### GET /networks/{id}/usage
- endpoint added

#### GET /nodes
- added the new optional `query` request parameter `cluster_id`
- added the non-success response with the status `400`
- added the optional property `data/items/cpu_features` to the response with the `200` status
- added the optional property `data/items/cpu_mhz` to the response with the `200` status
- added the optional property `data/items/cpu_models` to the response with the `200` status
- added the optional property `data/items/cpu_vendor` to the response with the `200` status
- added the optional property `data/items/iscsi_error` to the response with the `200` status
- added the optional property `data/items/wg_address` to the response with the `200` status
- added the optional property `data/items/wg_public_key` to the response with the `200` status

#### GET /nodes/{id}
- added the optional property `data/cpu_features` to the response with the `200` status
- added the optional property `data/cpu_mhz` to the response with the `200` status
- added the optional property `data/cpu_models` to the response with the `200` status
- added the optional property `data/cpu_vendor` to the response with the `200` status
- added the optional property `data/iscsi_error` to the response with the `200` status
- added the optional property `data/wg_address` to the response with the `200` status
- added the optional property `data/wg_public_key` to the response with the `200` status

#### GET /nodes/{id}/iscsi
- added the optional property `data/error` to the response with the `200` status
- added the optional property `data/sessions/items/error` to the response with the `200` status

#### POST /nodes/{id}/iscsi/rescan
- endpoint added

#### POST /nodes/{id}/move
- endpoint added

#### GET /permissions
- endpoint added

#### POST /permissions
- endpoint added

#### GET /permissions/effective
- endpoint added

#### DELETE /permissions/{id}
- endpoint added

#### PATCH /permissions/{id}
- endpoint added

#### GET /privileges
- endpoint added

#### POST /reserved-ips
- added the new optional request property `cluster_id`

#### GET /roles
- api tag `access` added
- api tag `roles` removed
- added the optional property `data/items/builtin` to the response with the `200` status
- added the optional property `data/items/created_at` to the response with the `200` status
- added the optional property `data/items/id` to the response with the `200` status
- added the optional property `data/items/permissions` to the response with the `200` status
- added the optional property `data/items/updated_at` to the response with the `200` status
- removed the optional property `data/items/display_name` from the response with the `200` status
- removed the optional property `data/items/fleet_only` from the response with the `200` status
- removed the optional property `data/items/scope_kinds` from the response with the `200` status

#### POST /roles
- endpoint added

#### DELETE /roles/{id}
- endpoint added

#### GET /roles/{id}
- endpoint added

#### PATCH /roles/{id}
- endpoint added

#### GET /routers
- added the optional property `data/items/cluster_ids` to the response with the `200` status
- added the optional property `data/items/gateway/cluster_gateways` to the response with the `200` status
- added the optional property `data/items/other_cluster_count` to the response with the `200` status

#### POST /routers
- added the new optional request property `cluster_ids`
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/gateway/cluster_gateways` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### GET /routers/{id}
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/gateway/cluster_gateways` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### PATCH /routers/{id}
- endpoint added

#### DELETE /routers/{id}/gateway
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/gateway/cluster_gateways` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### PUT /routers/{id}/gateway
- added the new optional request property `cluster_gateways`
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/gateway/cluster_gateways` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### PATCH /routers/{id}/name
- added the optional property `data/cluster_ids` to the response with the `200` status
- added the optional property `data/gateway/cluster_gateways` to the response with the `200` status
- added the optional property `data/other_cluster_count` to the response with the `200` status

#### GET /routers/{id}/usage
- endpoint added

#### DELETE /routers/{id}/vpn
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### GET /routers/{id}/vpn
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### PATCH /routers/{id}/vpn
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### PUT /routers/{id}/vpn
- added the new optional request property `oneOf[#/components/schemas/EnableVPNRequest]/cluster_id`
- removed the non-success response with the status `503`

#### GET /routers/{id}/vpn/connections
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### POST /routers/{id}/vpn/connections
- removed the non-success response with the status `503`

#### DELETE /routers/{id}/vpn/connections/{connectionId}
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### PUT /routers/{id}/vpn/connections/{connectionId}
- removed the non-success response with the status `503`

#### DELETE /routers/{id}/vpn/remote-access
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### GET /routers/{id}/vpn/remote-access
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### PUT /routers/{id}/vpn/remote-access
- removed the non-success response with the status `503`

#### GET /routers/{id}/vpn/remote-access/clients
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### POST /routers/{id}/vpn/remote-access/clients
- removed the non-success response with the status `503`

#### DELETE /routers/{id}/vpn/remote-access/clients/{clientId}
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### PATCH /routers/{id}/vpn/remote-access/clients/{clientId}
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### GET /routers/{id}/vpn/remote-access/clients/{clientId}/config
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### POST /routers/{id}/vpn/restart
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### GET /routers/{id}/vpn/status
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

#### GET /service-accounts/{id}/bindings
- :warning: api path removed without deprecation

#### PUT /service-accounts/{id}/bindings
- :warning: api path removed without deprecation

#### POST /setup-tokens/redeem
- added the new optional request property `oneOf[#/components/schemas/redeemSetupTokenBody]/wg_public_key`
- added the optional property `data/tunnel` to the response with the `200` status

#### POST /setup/admin
- added the optional property `data/mfa_enrolled` to the response with the `200` status
- added the optional property `data/password_link` to the response with the `200` status

#### GET /storage-endpoints
- added the optional property `data/items/backups` to the response with the `200` status

#### POST /storage-endpoints
- added the optional property `data/backups` to the response with the `200` status

#### GET /storage-endpoints/names
- endpoint added

#### DELETE /storage-endpoints/{id}
- added the non-success response with the status `409`

#### GET /storage-endpoints/{id}
- added the optional property `data/backups` to the response with the `200` status

#### PUT /storage-endpoints/{id}
- added the optional property `data/backups` to the response with the `200` status

#### POST /storage-endpoints/{id}/test-location
- endpoint added

#### GET /tasks
- added the optional property `data/items/cluster_id` to the response with the `200` status

#### GET /tasks/{id}
- added the optional property `data/cluster_id` to the response with the `200` status

#### GET /users
- added the optional property `data/items/mfa_enrolled` to the response with the `200` status
- added the optional property `data/items/password_link` to the response with the `200` status

#### POST /users
- the request property `password` became optional
- request property `password` deprecated
- the `password` request property's minLength was unset from `8`
- added the optional property `data/mfa_enrolled` to the response with the `200` status
- added the optional property `data/password_link` to the response with the `200` status

#### GET /users/me
- added the optional property `data/mfa_enrolled` to the response with the `200` status
- added the optional property `data/password_link` to the response with the `200` status

#### DELETE /users/me/mfa
- endpoint added

#### GET /users/me/mfa
- endpoint added

#### POST /users/me/mfa/passkeys
- endpoint added

#### POST /users/me/mfa/passkeys/challenge
- endpoint added

#### POST /users/me/mfa/passkeys/options
- endpoint added

#### DELETE /users/me/mfa/passkeys/{id}
- endpoint added

#### POST /users/me/mfa/recovery-codes
- endpoint added

#### DELETE /users/me/mfa/totp
- endpoint added

#### POST /users/me/mfa/totp
- endpoint added

#### PUT /users/me/mfa/totp
- endpoint added

#### POST /users/me/terms
- added the optional property `data/mfa_enrolled` to the response with the `200` status
- added the optional property `data/password_link` to the response with the `200` status

#### GET /users/mfa-policy
- endpoint added

#### PUT /users/mfa-policy
- endpoint added

#### PATCH /users/{id}
- added the optional property `data/mfa_enrolled` to the response with the `200` status
- added the optional property `data/password_link` to the response with the `200` status

#### GET /users/{id}/bindings
- :warning: api path removed without deprecation

#### PUT /users/{id}/bindings
- :warning: api path removed without deprecation

#### GET /users/{id}/groups
- endpoint added

#### DELETE /users/{id}/mfa
- endpoint added

#### PUT /users/{id}/password
- :warning: removed the success response with the status `204`
- endpoint deprecated
- the request property `password` became optional
- request property `password` deprecated
- the `password` request property's minLength was unset from `8`
- removed the non-success response with the status `404`
- removed the non-success response with the status `409`
- removed the non-success response with the status `500`

#### POST /users/{id}/password-link
- endpoint added

#### GET /vms
- added the new optional `query` request parameter `cluster_id`
- added the non-success response with the status `400`
- added the optional property `data/items/cpu_baseline` to the response with the `200` status
- added the optional property `data/items/cpu_limit_mhz` to the response with the `200` status
- added the optional property `data/items/max_cpu_mhz` to the response with the `200` status

#### POST /vms
- added the new optional request property `cpu_limit_mhz`
- added the new optional request property `folder_id`

#### GET /vms/{id}
- added the optional property `data/cpu_baseline` to the response with the `200` status
- added the optional property `data/cpu_limit_mhz` to the response with the `200` status
- added the optional property `data/max_cpu_mhz` to the response with the `200` status

#### PATCH /vms/{id}
- added the new optional request property `cpu_limit_mhz`

#### GET /vms/{id}/backups
- added the optional property `data/items/prefix` to the response with the `200` status
- added the optional property `data/items/storage_endpoint_id` to the response with the `200` status

#### POST /vms/{id}/backups
- added the new optional request property `prefix`
- added the new optional request property `storage_endpoint_id`
- the request property `datastore_id` became optional

#### PATCH /vms/{id}/folder
- added the optional property `data/cpu_baseline` to the response with the `200` status
- added the optional property `data/cpu_limit_mhz` to the response with the `200` status
- added the optional property `data/max_cpu_mhz` to the response with the `200` status

#### PUT /vms/{id}/ha
- added the optional property `data/cpu_baseline` to the response with the `200` status
- added the optional property `data/cpu_limit_mhz` to the response with the `200` status
- added the optional property `data/max_cpu_mhz` to the response with the `200` status

#### PATCH /vms/{id}/name
- added the optional property `data/cpu_baseline` to the response with the `200` status
- added the optional property `data/cpu_limit_mhz` to the response with the `200` status
- added the optional property `data/max_cpu_mhz` to the response with the `200` status

#### GET /vpn/gateways
- added the non-success response with the status `422`
- removed the non-success response with the status `503`

## Components
- removed the schema `EffectivePermissions`
- removed the schema `EffectivePermissionsEnvelope`
- removed the schema `RoleBinding`
- removed the schema `RoleBindingListEnvelope`
- removed the schema `RoleInfo`
- removed the schema `ScopePermissions`
- removed the schema `replaceBindingsBody`
- removed the schema `roleBindingBody`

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
