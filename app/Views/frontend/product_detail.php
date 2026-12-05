<?php
use App\Core\Response;
$baseUrl = Response::baseUrl();

$primaryImg = \App\Helpers\Uploader::imageUrl($product['primary_image'] ?? null);

$galleryImages = $product['images'] ?? [];
if (empty($galleryImages) && !empty($primaryImg)) {
    $galleryImages = [['image_path' => $primaryImg]];
}

$currentUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '');

$authUser = \App\Helpers\Session::get('auth_user');
$isOwnProduct = \App\Models\Supplier::isOwnedByCurrentSupplier($product);

$productCertificates = !empty($product['certificates']) ? $product['certificates'] : \App\Models\ProductCertificate::getForProduct((int)$product['id']);
$supplierCertificationTags = !empty($product['supplier_id']) ? \App\Models\SupplierCertificationTag::getForSupplier((int)$product['supplier_id']) : [];
?>

<!-- Schema.org JSON-LD Structured Data for Technical SEO -->
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": <?= json_encode($product['name'] ?? $product['title']) ?>,
  "image": <?= json_encode($primaryImg) ?>,
  "description": <?= json_encode($product['short_description'] ?? $product['description'] ?? '') ?>,
  "sku": <?= json_encode($product['sku'] ?? 'SJ-' . $product['id']) ?>,
  "brand": {
    "@type": "Brand",
    "name": <?= json_encode($product['brand_name'] ?? 'Sports Junction') ?>
  },
  "offers": {
    "@type": "AggregateOffer",
    "url": <?= json_encode($currentUrl) ?>,
    "priceCurrency": "INR",
    "lowPrice": <?= (float)$product['min_price'] ?>,
    "highPrice": <?= (float)$product['max_price'] ?>,
    "offerCount": "1",
    "availability": "https://schema.org/InStock",
    "itemCondition": "https://schema.org/NewCondition"
  }
}
</script>

<!-- Breadcrumb Navigation -->
<div class="bg-surface-container-low/70 border-b border-surface-container py-3">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-xs text-outline font-medium flex-wrap">
            <a href="<?= htmlspecialchars($baseUrl) ?>/" class="hover:text-primary transition-colors">Home</a>
            <span>/</span>
            <a href="<?= htmlspecialchars($baseUrl) ?>/products" class="hover:text-primary transition-colors">Products</a>
            <?php if (!empty($product['category_slug'])): ?>
                <span>/</span>
                <a href="<?= htmlspecialchars($baseUrl) ?>/category/<?= htmlspecialchars($product['category_slug']) ?>" class="hover:text-primary transition-colors">
                    <?= htmlspecialchars($product['category_name']) ?>
                </a>
            <?php endif; ?>
            <?php if (!empty($product['subcategory_slug'])): ?>
                <span>/</span>
                <a href="<?= htmlspecialchars($baseUrl) ?>/category/<?= htmlspecialchars($product['category_slug']) ?>/<?= htmlspecialchars($product['subcategory_slug']) ?>" class="hover:text-primary transition-colors">
                    <?= htmlspecialchars($product['subcategory_name']) ?>
                </a>
            <?php endif; ?>
            <span>/</span>
            <span class="text-primary font-bold truncate max-w-xs"><?= htmlspecialchars($product['name']) ?></span>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    <!-- Top Product Showcase Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-12">
        <!-- 1. LEFT GALLERY: 5 Cols -->
        <div class="lg:col-span-5 space-y-4">
            <!-- Main Hero Image Frame -->
            <div class="relative w-full aspect-square bg-white rounded-2xl border border-surface-container shadow-sm overflow-hidden flex items-center justify-center p-4">
                <img id="mainProductDisplay" src="<?= htmlspecialchars($primaryImg) ?>" alt="<?= htmlspecialchars($product['name']) ?>" onerror="window.handleImageError ? window.handleImageError(this, '<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.jpg') : (this.onerror=null, this.src='<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.jpg');" class="max-h-full max-w-full object-contain transition-all duration-300">
                
                <?php if (!empty($productCertificates)): ?>
                    <div class="absolute top-4 left-4 z-10 flex flex-wrap gap-2 items-start max-w-[85%] pointer-events-none">
                        <?php foreach ($productCertificates as $cert): ?>
                            <?php 
                                $cIcon = trim($cert['icon'] ?? 'verified');
                                $isImg = (str_starts_with($cIcon, '/') || str_starts_with($cIcon, 'http') || str_contains($cIcon, '.'));
                                $iconUrl = $isImg ? \App\Core\Response::formatImageUrl($cIcon) : '';
                            ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md text-slate-800 text-[11px] font-bold shadow-md border border-slate-200/90 tracking-wide">
                                <?php if ($isImg): ?>
                                    <img src="<?= htmlspecialchars($iconUrl) ?>" alt="<?= htmlspecialchars($cert['name']) ?>" class="w-4 h-4 object-contain rounded-xs shrink-0" onerror="this.style.display='none';">
                                <?php else: ?>
                                    <span class="material-symbols-outlined text-[15px] text-amber-500 shrink-0"><?= htmlspecialchars($cIcon ?: 'verified') ?></span>
                                <?php endif; ?>
                                <span class="truncate"><?= htmlspecialchars($cert['name']) ?></span>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Thumbnail Carousel / Selector -->
            <?php if (!empty($galleryImages)): ?>
                <div class="flex items-center gap-3 overflow-x-auto pb-2 scrollbar-none">
                    <?php foreach ($galleryImages as $idx => $gImg): ?>
                        <?php 
                            $thumbSrc = \App\Helpers\Uploader::imageUrl($gImg['image_path'] ?? null);
                        ?>
                        <button type="button" onclick="changeMainImage('<?= htmlspecialchars($thumbSrc) ?>', this)" class="w-16 h-16 rounded-xl border-2 <?= $idx === 0 ? 'border-primary' : 'border-surface-container' ?> bg-white p-1 overflow-hidden shrink-0 hover:border-primary transition-all focus:outline-none thumb-btn">
                            <img src="<?= htmlspecialchars($thumbSrc) ?>" alt="Thumb" onerror="window.handleImageError ? window.handleImageError(this, '<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.jpg') : (this.onerror=null, this.src='<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.jpg');" class="w-full h-full object-cover rounded-lg">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Demonstration Video Callout if Available -->
            <?php if (!empty($product['video_url'])): ?>
                <a href="<?= htmlspecialchars($product['video_url']) ?>" target="_blank" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold border border-red-200 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">smart_display</span>
                    <span>Watch Factory Production Video</span>
                </a>
            <?php endif; ?>
        </div>

        <!-- 2. CENTER SPECS & PRICING: 4 Cols -->
        <div class="lg:col-span-4 space-y-4">
            <div>
                <div class="flex items-center gap-2 text-xs text-outline font-semibold mb-1">
                    <span>SKU: <strong class="text-on-surface"><?= htmlspecialchars($product['sku'] ?? 'SJ-PROD-' . $product['id']) ?></strong></span>
                    <span>•</span>
                    <span>Brand: <strong class="text-on-surface"><?= htmlspecialchars($product['brand_name'] ?? 'Sports Junction Partner') ?></strong></span>
                </div>
                <h1 class="font-headline font-extrabold text-xl sm:text-2xl text-on-surface leading-snug">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>
                <?php if (!empty($product['categories'])): ?>
                    <div class="flex flex-wrap items-center gap-1.5 pt-2">
                        <?php foreach ($product['categories'] as $c): ?>
                            <a href="<?= htmlspecialchars($baseUrl) ?>/category/<?= htmlspecialchars($c['slug']) ?>" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-900 border border-blue-200/70 text-[11px] font-semibold hover:bg-blue-100 transition-colors">
                                <span class="material-symbols-outlined text-[13px]">category</span>
                                <span><?= htmlspecialchars($c['name']) ?></span>
                            </a>
                        <?php endforeach; ?>
                        <?php if (!empty($product['subcategories'])): foreach ($product['subcategories'] as $sub): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-medium border border-slate-200">
                                <?= htmlspecialchars($sub['name']) ?>
                            </span>
                        <?php endforeach; endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Wholesale Price Tier Card -->
            <div class="p-4 rounded-2xl bg-surface-container-low border border-surface-container space-y-2">
                <div class="text-xs font-semibold text-outline uppercase tracking-wider">Wholesale Ex-Factory Tier</div>
                <div class="font-headline font-extrabold text-2xl sm:text-3xl text-blue-900 flex items-baseline gap-1">
                    $<?= number_format((float)$product['min_price'], 2) ?>
                    <?php if ((float)$product['max_price'] > (float)$product['min_price']): ?>
                        - $<?= number_format((float)$product['max_price'], 2) ?>
                    <?php endif; ?>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium text-on-surface pt-1">
                    <span>MOQ: <strong class="text-blue-900"><?= (int)$product['moq_quantity'] ?> <?= htmlspecialchars($product['moq_unit_name'] ?? 'pieces') ?></strong></span>
                    <span>•</span>
                    <span>Lead Time: <strong><?= htmlspecialchars($product['lead_time'] ?? '10 - 20 Days') ?></strong></span>
                </div>
            </div>

            <!-- Short Description -->
            <?php if (!empty(trim((string)($product['short_description'] ?? '')))): ?>
                <div class="text-xs sm:text-sm text-slate-600 leading-relaxed bg-slate-50/70 border border-slate-200/80 rounded-xl px-3.5 py-2.5">
                    <?= nl2br(htmlspecialchars(trim((string)$product['short_description']))) ?>
                </div>
            <?php endif; ?>

            <!-- Ready Stock & Sample Badge -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <?php if ((int)$product['sample_available'] === 1): ?>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 font-bold border border-emerald-200">
                        <span class="material-symbols-outlined text-[14px]">check_circle</span>
                        <span>Sample Available ($<?= number_format((float)($product['sample_price'] ?? $product['min_price']), 2) ?>)</span>
                    </span>
                <?php endif; ?>
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-50 text-blue-800 font-bold border border-blue-200">
                    <span class="material-symbols-outlined text-[14px]">inventory_2</span>
                    <span><?= number_format((int)$product['available_quantity']) ?> units available</span>
                </span>
            </div>

            <!-- Customization Capabilities Check (Only non-empty/active) -->
            <?php
            $hasCustom = !empty($product['custom_logo']) || !empty($product['custom_color']) || !empty($product['custom_packaging']) || !empty($product['oem_available']);
            ?>
            <?php if ($hasCustom): ?>
                <div class="space-y-2 pt-2 border-t border-surface-container">
                    <span class="text-xs font-bold uppercase tracking-wider text-outline block">Customization Capabilities</span>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <?php if (!empty($product['custom_logo'])): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 font-semibold border border-teal-200">
                                <span class="material-symbols-outlined text-[15px] text-teal-600">check_circle</span>
                                <span>Custom Logo Print</span>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($product['custom_color'])): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 font-semibold border border-teal-200">
                                <span class="material-symbols-outlined text-[15px] text-teal-600">check_circle</span>
                                <span>Pantone Colors</span>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($product['custom_packaging'])): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 font-semibold border border-teal-200">
                                <span class="material-symbols-outlined text-[15px] text-teal-600">check_circle</span>
                                <span>Custom Packaging</span>
                            </span>
                        <?php endif; ?>
                        <?php if (!empty($product['oem_available'])): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 font-semibold border border-teal-200">
                                <span class="material-symbols-outlined text-[15px] text-teal-600">check_circle</span>
                                <span>OEM / ODM Service</span>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Primary CTAs -->
            <div class="pt-4 space-y-2">
                <?php if ($isOwnProduct): ?>
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl space-y-3">
                        <div class="flex items-center gap-2 text-amber-900 font-headline font-bold text-sm">
                            <span class="material-symbols-outlined text-[20px] text-amber-600">storefront</span>
                            <span>This is your listed product</span>
                        </div>
                        <p class="text-xs text-amber-800 leading-relaxed">
                            You are viewing this product as its registered manufacturer. Inquiries and chat from yourself are disabled. You can update specifications, inventory, and pricing or manage inquiries from your supplier portal.
                        </p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <a href="<?= htmlspecialchars($baseUrl) ?>/supplier/products/edit/<?= (int)$product['id'] ?>" class="flex-1 min-w-[130px] py-2.5 px-4 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-headline font-bold text-xs shadow-sm transition-all flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                                <span>Edit Product</span>
                            </a>
                            <a href="<?= htmlspecialchars($baseUrl) ?>/supplier/enquiries" class="flex-1 min-w-[130px] py-2.5 px-4 rounded-xl bg-white border border-surface-container hover:bg-gray-50 text-slate-800 font-headline font-bold text-xs transition-colors flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px] text-teal-700">inbox</span>
                                <span>View Enquiries</span>
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex gap-2">
                        <button type="button" onclick="openInquiryModal('<?= htmlspecialchars(addslashes($product['name'])) ?>', '<?= htmlspecialchars(addslashes($product['supplier_name'] ?? 'Verified Indian Factory')) ?>', <?= (int)$product['moq_quantity'] ?>, <?= (int)$product['id'] ?>, <?= (int)($product['supplier_id'] ?? 1) ?>)" class="flex-1 py-3.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-headline font-bold text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">send</span>
                            <span>Send Direct Factory Inquiry</span>
                        </button>
                        <button type="button" id="btnDetailSort" data-product-sort-id="<?= (int)$product['id'] ?>" onclick="toggleSortProduct(<?= (int)$product['id'] ?>, this)" class="px-4 py-3.5 rounded-xl border border-surface-container bg-white hover:bg-blue-50 transition-all flex items-center justify-center gap-1.5 <?= (!empty($isInSortList) || !empty($isFavourite)) ? 'text-blue-900 border-blue-400 bg-blue-50 font-bold' : 'text-slate-600' ?>" title="<?= (!empty($isInSortList) || !empty($isFavourite)) ? 'In Sort List' : 'Shortlist' ?>">
                            <span class="material-symbols-outlined text-[20px] <?= (!empty($isInSortList) || !empty($isFavourite)) ? 'fill-1' : '' ?>">checklist</span>
                            <span class="sort-btn-text text-xs font-bold hidden sm:inline"><?= (!empty($isInSortList) || !empty($isFavourite)) ? 'In Sort List' : 'Shortlist' ?></span>
                        </button>
                    </div>
                    <!-- Chat & Negotiate Button -->
                    <button type="button" onclick="launchProductChat()" class="w-full py-3 rounded-xl bg-teal-800 hover:bg-teal-900 text-white font-headline font-bold text-xs shadow-sm transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                        <span>CHAT WITH SUPPLIER</span>
                    </button>
                    <button type="button" onclick="openSampleOrderModal(<?= (int)$product['id'] ?>, '<?= htmlspecialchars(addslashes($product['name'])) ?>', '<?= htmlspecialchars(addslashes($product['supplier_name'] ?? 'Verified Indian Factory')) ?>', <?= (int)($product['supplier_id'] ?? 1) ?>, <?= (float)($product['sample_price'] ?? 0) ?>)" class="w-full py-2.5 rounded-xl bg-white hover:bg-teal-50 text-teal-800 border border-teal-200 font-headline font-bold text-xs transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-teal-600">science</span>
                        <span>Order Prototype Sample (5-7 Days Dispatch)</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- 3. RIGHT VERIFIED SUPPLIER CARD: 3 Cols -->
        <div class="lg:col-span-3 space-y-4">
            <!-- Supplier Card -->
            <div class="bg-white rounded-2xl border border-surface-container p-5 shadow-sm space-y-4">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-teal-700 block">Verified Manufacturer</span>
                        <h4 class="font-headline font-bold text-sm text-on-surface mt-0.5">
                            <?php if (!empty($product['supplier_id'])): ?>
                                <a href="<?= htmlspecialchars($baseUrl) ?>/supplier/<?= (int)$product['supplier_id'] ?>" class="hover:text-teal-700 hover:underline transition-colors inline-flex items-center gap-1 group" title="View Factory Profile & Full Catalog">
                                    <span><?= htmlspecialchars($product['supplier_name'] ?? 'Verified Manufacturer') ?></span>
                                    <span class="material-symbols-outlined text-[14px] text-slate-400 group-hover:text-teal-700">open_in_new</span>
                                </a>
                            <?php else: ?>
                                <?= htmlspecialchars($product['supplier_name'] ?? 'Meerut Sports Gear Ltd') ?>
                            <?php endif; ?>
                        </h4>
                    </div>
                    <span class="material-symbols-outlined text-[24px] text-teal-600">verified</span>
                </div>

                <div class="space-y-2 text-xs text-outline pt-2 border-t border-surface-container">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-blue-700">location_on</span>
                        <span><?= htmlspecialchars($product['city_name'] ?? 'Meerut') ?>, <?= htmlspecialchars($product['country_name'] ?? 'India') ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-teal-600">bolt</span>
                        <span>Response SLA: <strong>&lt; 2.4 Hours</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-blue-700">security</span>
                        <span>Direct Factory (Zero Commission)</span>
                    </div>
                </div>

                <div class="p-3 bg-surface-container-low rounded-xl text-xs space-y-1">
                    <div class="font-bold text-on-surface flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px] text-teal-600">verified_user</span>
                        <span>Verified Manufacturing</span>
                    </div>
                    <p class="text-[11px] text-outline leading-tight">
                        Direct wholesale sourcing from audited Indian sports factories with rigorous pre-shipment quality checks.
                    </p>
                </div>

                <?php if ($isOwnProduct): ?>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/supplier/products/edit/<?= (int)$product['id'] ?>" class="w-full py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold transition-colors flex items-center justify-center gap-1.5 shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">edit</span>
                        <span>Manage / Edit Product</span>
                    </a>
                <?php else: ?>
                    <button type="button" onclick="openInquiryModal('Contact Supplier: <?= htmlspecialchars(addslashes($product['name'])) ?>', '<?= htmlspecialchars(addslashes($product['supplier_name'] ?? 'Verified Factory')) ?>', <?= (int)$product['moq_quantity'] ?>, <?= (int)$product['id'] ?>, <?= (int)($product['supplier_id'] ?? 1) ?>)" class="w-full py-2.5 rounded-xl bg-surface-container-low hover:bg-surface-container-high text-blue-900 text-xs font-bold transition-colors">
                        Contact Factory Rep
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- TABS SECTION: DESCRIPTION, SPECIFICATIONS & LOGISTICS -->
    <div class="bg-white rounded-2xl border border-surface-container shadow-sm p-6 mb-12">
        <div class="border-b border-surface-container mb-6">
            <nav class="flex flex-wrap items-center gap-6 sm:gap-8 text-sm font-headline font-bold">
                <button type="button" onclick="switchTab('description', this)" class="pb-3 border-b-2 border-primary text-primary tab-nav-btn focus:outline-none">
                    Product Description
                </button>
                <button type="button" onclick="switchTab('specs', this)" class="pb-3 border-b-2 border-transparent text-outline hover:text-on-surface tab-nav-btn focus:outline-none">
                    Technical Specifications
                </button>
                <button type="button" onclick="switchTab('logistics', this)" class="pb-3 border-b-2 border-transparent text-outline hover:text-on-surface tab-nav-btn focus:outline-none">
                    Packaging & Shipping
                </button>
                <button type="button" onclick="switchTab('factory', this)" class="pb-3 border-b-2 border-transparent text-outline hover:text-on-surface tab-nav-btn focus:outline-none">
                    Factory Audit & Quality Control
                </button>
            </nav>
        </div>

        <!-- TAB 1: PRODUCT DESCRIPTION (LONG DESC) -->
        <div id="tab-content-description" class="tab-pane-content space-y-4">
            <h3 class="font-headline font-bold text-base text-on-surface mb-3">Product Description</h3>
            <?php if (!empty(trim((string)($product['description'] ?? '')))): ?>
                <div class="text-xs sm:text-sm text-slate-700 leading-relaxed space-y-3">
                    <?= nl2br(htmlspecialchars(trim((string)$product['description']))) ?>
                </div>
            <?php else: ?>
                <div class="py-4 px-4 text-center text-xs text-outline border border-surface-container rounded-xl">
                    Detailed product description is available upon direct inquiry.
                </div>
            <?php endif; ?>
        </div>

        <!-- TAB 2: TECHNICAL SPECS -->
        <div id="tab-content-specs" class="tab-pane-content hidden space-y-4">
            <h3 class="font-headline font-bold text-base text-on-surface mb-3">Specification Matrix</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-surface-container rounded-xl overflow-hidden">
                    <tbody class="divide-y divide-surface-container">
                        <?php if (!empty($product['material'])): ?>
                            <tr class="bg-surface-container-low/50">
                                <td class="py-3 px-4 font-semibold text-outline w-1/3">Material Composition</td>
                                <td class="py-3 px-4 text-on-surface font-medium"><?= htmlspecialchars($product['material']) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if (!empty($product['colors'])): ?>
                            <tr>
                                <td class="py-3 px-4 font-semibold text-outline">Available Colors</td>
                                <td class="py-3 px-4 text-on-surface font-medium"><?= htmlspecialchars($product['colors']) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if (!empty($product['size'])): ?>
                            <tr class="bg-surface-container-low/50">
                                <td class="py-3 px-4 font-semibold text-outline">Dimensions / Size</td>
                                <td class="py-3 px-4 text-on-surface font-medium"><?= htmlspecialchars($product['size']) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if (!empty($product['weight'])): ?>
                            <tr>
                                <td class="py-3 px-4 font-semibold text-outline">Unit Weight</td>
                                <td class="py-3 px-4 text-on-surface font-medium"><?= htmlspecialchars($product['weight']) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if (!empty($product['customization_details'])): ?>
                            <tr class="bg-surface-container-low/50">
                                <td class="py-3 px-4 font-semibold text-outline">Customization Guidance</td>
                                <td class="py-3 px-4 text-on-surface font-medium"><?= nl2br(htmlspecialchars($product['customization_details'])) ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if (empty($product['material']) && empty($product['colors']) && empty($product['size']) && empty($product['weight']) && empty($product['customization_details'])): ?>
                            <tr>
                                <td class="py-4 px-4 text-center text-outline" colspan="2">Standard factory specifications available upon direct inquiry.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 2: PACKAGING & LOGISTICS -->
        <div id="tab-content-logistics" class="tab-pane-content hidden space-y-4">
            <h3 class="font-headline font-bold text-base text-on-surface mb-3">Freight & Shipping Terms</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-surface-container rounded-xl overflow-hidden">
                    <tbody class="divide-y divide-surface-container">
                        <tr class="bg-surface-container-low/50">
                            <td class="py-3 px-4 font-semibold text-outline w-1/3">Ships From</td>
                            <td class="py-3 px-4 text-on-surface font-medium"><?= htmlspecialchars($product['city_name'] ?? 'Meerut') ?>, <?= htmlspecialchars($product['country_name'] ?? 'India') ?></td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold text-outline">Estimated Production SLA</td>
                            <td class="py-3 px-4 text-on-surface font-medium"><?= htmlspecialchars($product['lead_time'] ?? '10 - 20 Business Days') ?></td>
                        </tr>
                        <tr class="bg-surface-container-low/50">
                            <td class="py-3 px-4 font-semibold text-outline">Logistics & Ports</td>
                            <td class="py-3 px-4 text-on-surface font-medium"><?= htmlspecialchars($product['shipping_info'] ?? 'FOB Nhava Sheva (Mumbai) / Mundra Port or Express Air Courier') ?></td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-semibold text-outline">Export Packaging</td>
                            <td class="py-3 px-4 text-on-surface font-medium"><?= !empty(trim((string)($product['export_packaging'] ?? ''))) ? htmlspecialchars($product['export_packaging']) : 'Standard export packaging (available upon request)' ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB 3: FACTORY AUDIT & QUALITY CONTROL -->
        <div id="tab-content-factory" class="tab-pane-content hidden space-y-6">
            <div>
                <h3 class="font-headline font-bold text-base text-on-surface mb-1">Audited Manufacturing Standards & Certifications</h3>
                <p class="text-xs text-outline leading-relaxed">
                    This factory line and production lots are audited under the Sports Junction Verified Quality program with mandatory pre-shipment quality verification.
                </p>
            </div>

            <!-- Dynamic Product Certificates -->
            <?php if (!empty($productCertificates)): ?>
                <div class="space-y-3">
                    <h4 class="font-headline font-bold text-xs uppercase tracking-wider text-teal-800">Product Line Certifications (<?= count($productCertificates) ?>)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <?php foreach ($productCertificates as $cert): ?>
                            <div class="p-4 rounded-xl bg-teal-50/50 border border-teal-200/80 space-y-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <?php 
                                    $cIcon = trim($cert['icon'] ?? 'verified');
                                    $isImg = (str_starts_with($cIcon, '/') || str_starts_with($cIcon, 'http') || str_contains($cIcon, '.'));
                                    if ($isImg): ?>
                                        <img src="<?= htmlspecialchars(\App\Core\Response::formatImageUrl($cIcon)) ?>" class="w-5 h-5 object-contain rounded" alt="">
                                    <?php else: ?>
                                        <span class="material-symbols-outlined text-[22px] text-teal-700"><?= htmlspecialchars($cIcon ?: 'verified') ?></span>
                                    <?php endif; ?>
                                    <h5 class="font-bold text-xs text-slate-900"><?= htmlspecialchars($cert['name']) ?></h5>
                                </div>
                                <?php if (!empty($cert['issuing_authority'])): ?>
                                    <div class="text-[11px] text-teal-800 font-semibold">Authority: <?= htmlspecialchars($cert['issuing_authority']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($cert['description'])): ?>
                                    <p class="text-[11px] text-slate-600 leading-tight"><?= htmlspecialchars($cert['description']) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($cert['certificate_number'])): ?>
                                    <div class="text-[10px] text-slate-500 pt-1">Certificate #: <span class="font-mono font-bold"><?= htmlspecialchars($cert['certificate_number']) ?></span></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Dynamic Supplier Certification Tags -->
            <?php if (!empty($supplierCertificationTags)): ?>
                <div class="space-y-3 pt-2">
                    <h4 class="font-headline font-bold text-xs uppercase tracking-wider text-blue-900">Factory Audit & Management Tags (<?= count($supplierCertificationTags) ?>)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <?php foreach ($supplierCertificationTags as $stag): ?>
                            <div class="p-4 rounded-xl bg-blue-50/50 border border-blue-200/80 space-y-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <?php 
                                    $sIcon = trim($stag['icon'] ?? 'verified_user');
                                    $isStagImg = (str_starts_with($sIcon, '/') || str_starts_with($sIcon, 'http') || str_contains($sIcon, '.'));
                                    if ($isStagImg): ?>
                                        <img src="<?= htmlspecialchars(\App\Core\Response::formatImageUrl($sIcon)) ?>" class="w-5 h-5 object-contain rounded" alt="">
                                    <?php else: ?>
                                        <span class="material-symbols-outlined text-[22px] text-blue-700"><?= htmlspecialchars($sIcon ?: 'verified_user') ?></span>
                                    <?php endif; ?>
                                    <h5 class="font-bold text-xs text-slate-900"><?= htmlspecialchars($stag['name']) ?></h5>
                                </div>
                                <?php if (!empty($stag['category'])): ?>
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 mb-1"><?= htmlspecialchars($stag['category']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($stag['description'])): ?>
                                    <p class="text-[11px] text-slate-600 leading-tight"><?= htmlspecialchars($stag['description']) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (empty($productCertificates) && empty($supplierCertificationTags)): ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 rounded-xl bg-surface-container-low border border-surface-container">
                        <span class="material-symbols-outlined text-[24px] text-teal-600 mb-2">verified</span>
                        <h4 class="font-bold text-xs text-on-surface">Verified Manufacturer</h4>
                        <p class="text-[11px] text-outline mt-1">Direct Indian sports gear manufacturing plant verified by Sports Junction.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-surface-container-low border border-surface-container">
                        <span class="material-symbols-outlined text-[24px] text-blue-700 mb-2">fact_check</span>
                        <h4 class="font-bold text-xs text-on-surface">Batch Quality Testing</h4>
                        <p class="text-[11px] text-outline mt-1">Pre-shipment dimensional, packaging, and cosmetic quality check reports included.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-surface-container-low border border-surface-container">
                        <span class="material-symbols-outlined text-[24px] text-teal-600 mb-2">groups</span>
                        <h4 class="font-bold text-xs text-on-surface">Ethical Labor Standards</h4>
                        <p class="text-[11px] text-outline mt-1">Zero tolerance for child labor, fair wages, and worker safety protocols.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- RELATED PRODUCTS SECTION -->
    <?php if (!empty($relatedProducts)): ?>
        <?php
            $currentUser = \App\Helpers\Session::get('auth_user');
            $buyerSortIds = [];
            if ($currentUser && ($currentUser['role'] ?? '') === 'BUYER') {
                try {
                    $buyerSortIds = \App\Models\BuyerFavourite::getBuyerSortProductIds((int)$currentUser['id']);
                } catch (\Throwable $e) {
                    $buyerSortIds = [];
                }
            } else {
                try {
                    $buyerSortIds = \App\Models\BuyerFavourite::getGuestSortIds();
                } catch (\Throwable $e) {
                    $buyerSortIds = [];
                }
            }
        ?>
        <div class="space-y-6 mt-12">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-800">Related Catalog</span>
                    <h3 class="font-headline font-bold text-xl text-on-surface mt-0.5">Recommended Sourcing Alternates</h3>
                </div>
                <a href="<?= htmlspecialchars($baseUrl) ?>/category/<?= htmlspecialchars($product['category_slug'] ?? '') ?>" class="text-xs font-bold text-blue-700 hover:underline">
                    View More in <?= htmlspecialchars($product['category_name'] ?? 'Category') ?> &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($relatedProducts as $rel): ?>
                    <?php 
                        $relUrl = htmlspecialchars($baseUrl) . '/product/' . htmlspecialchars($rel['slug'] ?? (string)$rel['id']);
                        $relImg = \App\Helpers\Uploader::imageUrl($rel['primary_image'] ?? null);
                        $inSort = in_array((int)$rel['id'], $buyerSortIds, true);
                    ?>
                    <div class="bg-white rounded-2xl border border-surface-container shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col justify-between group">
                        <!-- Image Container -->
                        <div class="relative w-full h-56 bg-white border-b border-slate-100 overflow-hidden p-3">
                            <a href="<?= $relUrl ?>" class="w-full h-full flex items-center justify-center">
                                <img src="<?= htmlspecialchars($relImg) ?>" alt="<?= htmlspecialchars($rel['name']) ?>" onerror="window.handleImageError ? window.handleImageError(this, '<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.jpg') : (this.onerror=null, this.src='<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.jpg');" class="max-w-full max-h-full w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                            </a>
                            
                            <?php if (!empty($rel['certificates'])): ?>
                                <div class="absolute top-3 left-3 flex flex-col gap-1 items-start max-w-[80%] pointer-events-none">
                                    <?php foreach ($rel['certificates'] as $c): ?>
                                        <?php 
                                            $cIcon = trim($c['icon'] ?? 'verified');
                                            $isImg = (str_starts_with($cIcon, '/') || str_starts_with($cIcon, 'http') || str_contains($cIcon, '.'));
                                            $iconUrl = $isImg ? \App\Core\Response::formatImageUrl($cIcon) : '';
                                        ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white/95 backdrop-blur-md text-[10px] font-bold text-slate-800 shadow-sm border border-slate-200/80 max-w-full">
                                            <?php if ($isImg): ?>
                                                <img src="<?= htmlspecialchars($iconUrl) ?>" alt="" class="w-3.5 h-3.5 object-contain rounded-xs shrink-0" onerror="this.style.display='none';">
                                            <?php else: ?>
                                                <span class="material-symbols-outlined text-[13px] text-amber-500 shrink-0"><?= htmlspecialchars($cIcon ?: 'verified') ?></span>
                                            <?php endif; ?>
                                            <span class="truncate"><?= htmlspecialchars($c['name']) ?></span>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="absolute top-3 right-3 flex items-center gap-1.5 z-10">
                                <span class="px-2 py-0.5 rounded-md bg-blue-700 text-white font-mono text-[10px] font-bold shadow-sm">
                                    OEM / ODM
                                </span>
                                <button type="button" 
                                    data-product-sort-id="<?= (int)$rel['id'] ?>"
                                    onclick="toggleSortProduct(<?= (int)$rel['id'] ?>, this)" 
                                    class="sort-btn w-7 h-7 rounded-full bg-white/95 backdrop-blur-md shadow-xs border <?= $inSort ? 'text-blue-900 border-blue-500 bg-blue-50' : 'text-slate-600 border-slate-200 hover:text-blue-900 hover:border-blue-400' ?> flex items-center justify-center transition-all cursor-pointer" 
                                    title="<?= $inSort ? 'In Sort List' : 'Add to Sort' ?>">
                                    <span class="material-symbols-outlined text-[16px] <?= $inSort ? 'fill-1' : '' ?>">checklist</span>
                                </button>
                            </div>
                        </div>

                        <!-- Content Body -->
                        <div class="p-5 flex flex-col flex-1 justify-between">
                            <div>
                                <div class="text-[11px] text-outline font-semibold uppercase tracking-wider mb-1">
                                    <?= htmlspecialchars($rel['category_name'] ?? $product['category_name'] ?? 'Sports Gear') ?>
                                </div>
                                <h4 class="font-headline font-bold text-sm text-on-surface line-clamp-2 mb-2 group-hover:text-blue-700 transition-colors">
                                    <a href="<?= $relUrl ?>"><?= htmlspecialchars($rel['name']) ?></a>
                                </h4>

                                <!-- Price Range -->
                                <div class="mt-2 mb-3">
                                    <div class="font-headline font-extrabold text-base text-blue-900">
                                        $<?= number_format((float)$rel['min_price'], 2) ?>
                                        <?php if ((float)($rel['max_price'] ?? 0) > (float)$rel['min_price']): ?>
                                            - $<?= number_format((float)$rel['max_price'], 2) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex items-center gap-3 text-xs text-outline mt-1 font-medium">
                                        <span>MOQ: <strong class="text-on-surface"><?= (int)$rel['moq_quantity'] ?> <?= htmlspecialchars($rel['moq_unit_name'] ?? 'units') ?></strong></span>
                                        <span>•</span>
                                        <span><?= htmlspecialchars($rel['country_name'] ?? 'India') ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Footer CTAs (50% Shortlist / 50% Chat Now) -->
                            <div class="pt-3 border-t border-surface-container grid grid-cols-2 gap-2">
                                <!-- Button 1: Shortlist -->
                                <button type="button" 
                                    data-product-sort-id="<?= (int)$rel['id'] ?>"
                                    onclick="toggleSortProduct(<?= (int)$rel['id'] ?>, this)" 
                                    class="sort-footer-btn w-full py-2 text-center rounded-xl <?= $inSort ? 'bg-blue-50 text-blue-900 border border-blue-400' : 'bg-surface-container-low hover:bg-surface-container-high text-blue-900 border border-slate-200/80' ?> text-xs font-bold transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs" 
                                    title="<?= $inSort ? 'In Sort List' : 'Add to Sort' ?>">
                                    <span class="material-symbols-outlined text-[15px] <?= $inSort ? 'text-blue-900 fill-1' : 'text-slate-600' ?>">checklist</span>
                                    <span class="btn-sort-label"><?= $inSort ? 'Shortlisted' : 'Shortlist' ?></span>
                                </button>

                                <!-- Button 2: Chat Now -->
                                <button type="button" 
                                    onclick="openProductChat(<?= htmlspecialchars(json_encode([
                                        'id' => (int)$rel['id'],
                                        'product_id' => (int)$rel['id'],
                                        'supplier_id' => (int)($rel['supplier_id'] ?? 1),
                                        'title' => $rel['name'] ?? $rel['title'] ?? '',
                                        'name' => $rel['name'] ?? $rel['title'] ?? '',
                                        'primary_image' => $relImg,
                                        'min_price' => (float)($rel['min_price'] ?? 0),
                                        'max_price' => (float)($rel['max_price'] ?? 0),
                                        'moq_quantity' => (int)($rel['moq_quantity'] ?? 1),
                                        'supplier_name' => $rel['supplier_name'] ?? 'Verified Factory'
                                    ])) ?>)" 
                                    class="w-full py-2 text-center rounded-xl bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs">
                                    <span class="material-symbols-outlined text-[15px]">chat</span>
                                    <span>Chat Now</span>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    function changeMainImage(src, btn) {
        document.getElementById('mainProductDisplay').src = src;
        document.querySelectorAll('.thumb-btn').forEach(b => {
            b.classList.remove('border-primary');
            b.classList.add('border-surface-container');
        });
        btn.classList.remove('border-surface-container');
        btn.classList.add('border-primary');
    }

    function switchTab(tabId, btn) {
        document.querySelectorAll('.tab-pane-content').forEach(el => el.classList.add('hidden'));
        document.getElementById(`tab-content-${tabId}`)?.classList.remove('hidden');

        document.querySelectorAll('.tab-nav-btn').forEach(b => {
            b.classList.remove('border-primary', 'text-primary');
            b.classList.add('border-transparent', 'text-outline');
        });
        btn.classList.remove('border-transparent', 'text-outline');
        btn.classList.add('border-primary', 'text-primary');
    }

    function launchProductChat() {
        <?php if ($isOwnProduct): ?>
            alert('You cannot start a chat about your own product.');
            return;
        <?php endif; ?>
        if (typeof openProductChat === 'function') {
            openProductChat({
                id: <?= (int)$product['id'] ?>,
                title: <?= json_encode($product['name'] ?? $product['title']) ?>,
                price: <?= (float)$product['min_price'] ?>,
                moq: <?= (int)$product['moq_quantity'] ?>,
                supplier_id: <?= (int)($product['supplier_id'] ?? 1) ?>,
                supplier_name: <?= json_encode($product['supplier_name'] ?? 'Verified Indian Factory') ?>,
                image: <?= json_encode($primaryImg) ?>
            });
        }
    }
</script>
