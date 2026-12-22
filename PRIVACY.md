# CmsWebsite: privacy and data handling

## Scope

CmsWebsite is a BASE3 project composition containing the database-backed public demonstration website and ContentManagement. The document describes source-verified project code, not a deployed privacy notice or a claim of GDPR compliance.

## Processing and persistence

The example pages contain no contact form and do not submit personal information to this project. Their text and translations are stored in CMS relational tables; layout and interface translations remain in project code. The configured `Base3Tools` file status handler can read/write user-scoped status files when the active identity and application require it, but the supplied anonymous demo does not write those files.

The project binds a MySQL/MariaDB database, a database migration runner, a PHP session service and BASE3 MultiLang. The consolidated CMS migration creates 18 content/navigation/template/translation tables, including localized scalar content fields. The `base3_cms_page.is_public` flag defaults to 0. CMS content can contain personal information entered by authorized editors. A PHP session can store an authenticated SingleAuth identity and the CMS CSRF token. The project verifies the exact `[singleauth]` user from private configuration and does not require or store XRM users, roles, or native permission grants.

## Retention and deletion

ContentManagement does not define a universal retention or backup-erasure schedule. CMS material persists in the project's configured database until edited, deleted through an authorized operation or removed by the operator's data lifecycle controls. PHP session and web server logs are controlled by their respective host backends. The project has no source-verified deployment retention policy, backup policy or data-subject removal workflow; these must be established before processing real personal information.

## External transfers and recipients

The database-backed demonstration and CMS source do not initiate third-party analytics or outbound personal-data transfers. Asset URLs come from the active BASE3 asset resolver and may be served from plugin directories or deployed public assets, subject to the operator's selected backend. Other host integrations, web-server logs, hosted databases, network providers and independently embedded displays have their own processing and transfer characteristics, which are not known from this source.

## Authorization and security

CMS pages and editing operations require affirmative permission decisions from the active `IAuthorizationService`; denied and indeterminate results cannot permit execution. The editor also checks a server session and CSRF token. Plain text and labels are HTML-escaped. The complete site requires runtime tests for authorization, session configuration, SQL storage, content escaping and accessibility before release.

## Known limits

The supplied sandbox has no reachable project database; live migrations and end-to-end CMS storage have not been verified. The host now selects the project SingleAuth authority; XRM RBAC is not a dependency. A valid private `[singleauth]` entry, secure HTTPS session cookies and the supported-language list required by MultiLang remain deployment responsibilities. The current implementation is not production-ready or verified privacy-compliant.

## Editorial setup workflow

The new protected CMS workspace adds page, template and navigation creation/update/delete calls using the existing project database and PHP session CSRF token. Content definitions survive deletion of their placements for intended reuse. Deletion of a CMS page is rejected while navigation items still reference it. The project has no verified automatic orphan-content cleanup or physical backup-erasure behavior. Workspace actions require the exact authenticated configured editor through the selected `IAuthorizationService`. This does not imply a global `system/admin` permission.

## Shared content areas

Authorized editors can add or remove page/template associations to reusable content areas. Removing a relation does not delete the referenced area or its content. Reuse across pages changes the audience able to see that content; the CMS validates edit access to all previously affected pages before accepting a new relation. Live authorization and retention behavior remain deployment-level acceptance requirements.

## Configuration-backed login and CMS page visibility

The standalone project composes existing `SingleAuth`, `SessionAuth` and `SelectedAccesscontrol`. The private `[singleauth] user` and SHA1 `pass` hash are read from deployment configuration; the CMS does not create or persist another user, account directory or role table. Login credentials are received through a POST form and the native authenticator compares a SHA1 hash. The existing PHP session retains the authenticated user identifier; its lifetime and cookie security are determined by the host. SingleAuth rejects non-POST logins and the reserved `internal` identity. No password or hash is intentionally sent to the browser beyond the user's submitted password or written to the CMS database.

The configured editor's identity is checked by the project's `SingleCmsAuthority` through `IAccesscontrol`; only it can perform CMS writes or administer public visibility. Its `IAuthorizationService` denies unknown scopes and delegates no rights to XRM tables. The public-view grant on a page uses one `is_public` flag in `base3_cms_page`, default false. The workspace exposes the fixed anonymous-view audience through the shared authorization-administration contract, without storing fabricated native roles. The CMS page and navigation renderers require a positive `view` decision before exposing content. The page authorization and database errors fail closed.

SHA1 is a legacy, fast password-hash algorithm and is insufficient as a modern long-term password-storage scheme. Account lockout, login throttling, session/cookie settings (Secure, HttpOnly, SameSite), HTTPS, backup retention, administrative logs and final deployment privacy notices must be independently verified. The source-only tests establish no production security guarantee or live database behavior.

