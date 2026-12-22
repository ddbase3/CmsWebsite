# CmsWebsite

The six public pages are stored in ContentManagement. The project owns the original website layout and the structured block definitions. Content fields, localized metadata, menu links, shared header/footer and placements are stored in the CMS database. The CSS artwork and layout remain code-owned. The original query URLs are accepted by the existing CMS route; canonical URLs use the CMS prettyname. There is no ModuledPage fallback.

The project uses the existing SingleAuth identity, SessionAuth, SingleCmsAuthority and CMS editor. Public pages require explicit public visibility. The existing CMS workspace and editor are the only editorial interfaces.

For deployment, import the supplied website SQL into the existing 5.2 database before applying the patch, while the site is offline. It creates the relational field table, registers block templates, inserts the six pages in German and English, and reconciles the consolidated migration checksum. Existing CMS records are retained. Run the supplied removal script after verifying the website. No import or removal script belongs in the runtime plugin.

The module ID and namespace are CmsWebsite. Existing content type names, page template names, login route and authorization authority remain unchanged to preserve stored CMS data and URLs. Remove the former Base3CmsWebsite module directory before serving requests and rebuild the generated class map and constructor cache.
