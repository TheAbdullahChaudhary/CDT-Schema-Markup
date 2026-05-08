# CDT Schema Markup

**Version:** 2.3  
**Author:** Muhammad Abdullah  
**WordPress:** 5.0+  
**PHP:** 7.4+

WordPress plugin that adds structured data (Schema.org) markup for Cairns Discovery Tours to improve SEO and enable rich snippets in Google search results.

## Features

- **LocalBusiness & TravelAgency Schema** - For homepage and about page
- **Product & Tour Schema** - For tour/product pages with ratings
- **Organization Schema** - For category/location pages (optional)
- **BreadcrumbList Schema** - For navigation breadcrumbs (optional)
- **Aggregate Ratings** - Display star ratings in Google search results
- **Per-Page Overrides** - Customize rating, reviews, and price for individual pages
- **Admin Settings Panel** - Easy configuration with visual interface
- **Rank Math Compatible** - Filters out duplicate Article schema

## Installation

1. Download `cdt-schema-plugin-fixed.zip`
2. Go to WordPress Admin → Plugins → Add New → Upload Plugin
3. Upload the zip file and activate
4. Go to **Dashboard → CDT Schema** to configure settings

## Configuration

### Admin Settings (Dashboard → CDT Schema)

#### Enable Schema On:

**✅ Homepage & About Page** (Recommended)
- Adds LocalBusiness + TravelAgency schema
- Includes business address, phone, hours, ratings
- Shows star ratings in Google for business searches

**✅ Tour/Product Pages** (Recommended)
- Adds Product + Tour schema with reviews
- Detects pages with `/tours/` in URL
- Shows star ratings and pricing in search results

**⚠️ Category/Location Pages** (Risky - Use with caution)
- Adds Organization + AggregateRating schema
- Only enable if reviews are visible on category pages
- May not show stars in Google if reviews aren't displayed

**⚠️ Breadcrumbs** (Optional)
- Adds BreadcrumbList schema
- Disable if Rank Math already adds breadcrumbs
- Prevents duplicate breadcrumb markup

#### Business Information:

- **Phone Number** - Contact phone (default: +61740283567)
- **Street Address** - Business street address
- **Locality/Suburb** - City/suburb (default: Whitfield)
- **Postcode** - Postal code (default: 4870)
- **Latitude/Longitude** - GPS coordinates for maps
- **Opening Hours** - Business opening time (default: 09:00)
- **Closing Hours** - Business closing time (default: 17:00)

#### Default Review Settings:

- **Default Rating** - Star rating (default: 4.9)
- **Default Review Count** - Number of reviews (default: 355)

These defaults are used when individual pages don't have custom values.

## Per-Page Customization

When editing any post, page, or product, you'll see a **⭐ Schema Data** meta box in the sidebar:

- **Rating** - Override default rating (e.g., 4.8)
- **Reviews** - Override default review count (e.g., 120)
- **Price (AUD)** - Set product/tour price (e.g., 195.00)

Leave fields empty to use default values from settings.

## Schema Types Generated

### 1. LocalBusiness + TravelAgency (Homepage/About)

```json
{
  "@type": ["LocalBusiness", "TravelAgency"],
  "name": "Cairns Discovery Tours",
  "telephone": "+61740283567",
  "address": {...},
  "geo": {...},
  "aggregateRating": {...},
  "openingHoursSpecification": [...]
}
```

### 2. Product + Tour (Tour Pages)

```json
{
  "@type": ["Product", "Tour"],
  "name": "Tour Name",
  "offers": {
    "price": "195.00",
    "priceCurrency": "AUD"
  },
  "aggregateRating": {...}
}
```

### 3. Organization (Category Pages)

```json
{
  "@type": "Organization",
  "name": "Category Name",
  "aggregateRating": {...}
}
```

### 4. BreadcrumbList (Navigation)

```json
{
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"position": 1, "name": "Home", ...},
    {"position": 2, "name": "Category", ...}
  ]
}
```

## How It Works

1. **Automatic Detection** - Plugin detects page type (homepage, tour, category, etc.)
2. **Schema Generation** - Generates appropriate schema based on settings
3. **Output in Head** - Adds JSON-LD script tags to `<head>` section
4. **Google Indexing** - Google reads schema and may show rich snippets

## Testing Your Schema

After activating and configuring:

1. Visit your website pages
2. View page source (Ctrl+U)
3. Look for `<script type="application/ld+json">` tags
4. Test with [Google Rich Results Test](https://search.google.com/test/rich-results)
5. Check [Schema Markup Validator](https://validator.schema.org/)

## Compatibility

- **Works with:** Rank Math, Yoast SEO, All in One SEO
- **Filters:** Removes duplicate Article schema from SEO plugins on non-blog pages
- **Theme Support:** Works with any WordPress theme
- **Page Builders:** Compatible with Bricks, Elementor, Gutenberg

## Best Practices

### ✅ Recommended Settings:

- Enable Homepage & About Page schema
- Enable Tour/Product Pages schema
- Use default ratings from Google Business Profile
- Update ratings periodically to match current reviews

### ⚠️ Use with Caution:

- Category page schema (only if reviews are visible)
- Breadcrumbs (check if Rank Math already adds them)

### ❌ Avoid:

- Fake or inflated ratings (Google may penalize)
- Adding schema without visible reviews on page
- Duplicate schema from multiple plugins

## Troubleshooting

**Stars not showing in Google?**
- Wait 2-4 weeks for Google to re-index
- Ensure reviews are visible on the page
- Test with Google Rich Results Test
- Check Google Search Console for errors

**Duplicate schema warnings?**
- Disable breadcrumbs if Rank Math adds them
- Check if other plugins add similar schema
- Use Schema Markup Validator to identify duplicates

**Schema not appearing?**
- Check if page type is enabled in settings
- View page source to confirm JSON-LD output
- Clear cache (site cache, CDN, browser)

## Changelog

### Version 2.3 (2026-05-08)
- Fixed schema output for tour pages
- Added per-page rating/review/price overrides
- Improved admin settings interface
- Added compatibility filters for Rank Math/Yoast
- Added warnings for risky settings

### Version 2.2
- Added category page schema support
- Added breadcrumb schema
- Improved tour page detection

### Version 2.1
- Added admin settings panel
- Added default values configuration
- Improved schema structure

### Version 2.0
- Complete rewrite with modular schema
- Added LocalBusiness + TravelAgency schema
- Added Product + Tour schema

## Support

For issues or questions, contact:
- **Author:** Muhammad Abdullah
- **WhatsApp:** +92 337 4840228

## License

This plugin is proprietary software developed for Cairns Discovery Tours.

## Resources

- [Schema.org Documentation](https://schema.org/)
- [Google Rich Results Test](https://search.google.com/test/rich-results)
- [Schema Markup Validator](https://validator.schema.org/)
- [Google Search Central](https://developers.google.com/search/docs/appearance/structured-data)
