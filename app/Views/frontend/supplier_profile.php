<?php
declare(strict_types=1);

use App\Core\Response;

$baseUrl = Response::baseUrl();
$supplierName = htmlspecialchars($supplier['company_name'] ?? 'Verified Manufacturer');
$cityName = htmlspecialchars($supplier['city_name'] ?? '');
$stateName = htmlspecialchars($supplier['state_name'] ?? '');
$countryName = htmlspecialchars($supplier['country_name'] ?? 'India');
$businessType = htmlspecialchars($supplier['business_type_name'] ?? 'Sports Equipment Manufacturer');
$address = htmlspecialchars($supplier['address'] ?? '');
$contactPerson = htmlspecialchars($supplier['contact_person'] ?? 'Factory Representative');
$supplierId = (int) ($supplier['id'] ?? 0);
$productCount = count($products);
$supplierTags = !empty($supplierId) ? \App\Models\SupplierCertificationTag::getForSupplier($supplierId) : [];
$isOwnSupplier = (\App\Models\Supplier::currentSupplierId() === $supplierId);
?>

<div class="bg-surface-container-lowest min-h-screen py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs text-outline font-medium">
            <a href="<?= $baseUrl ?>/" class="hover:text-primary transition-colors">Home</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a href="<?= $baseUrl ?>/products" class="hover:text-primary transition-colors">Manufacturers</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-on-surface font-semibold truncate max-w-xs"><?= $supplierName ?></span>
        </nav>

        <!-- FACTORY HERO HEADER CARD -->
        <div class="bg-white rounded-3xl border border-surface-container shadow-sm p-6 sm:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-6">
                <div class="flex items-center gap-5">
                    <!-- Factory Avatar / Logo Badge -->
                    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white p-1.5 shadow-md border border-surface-container flex-shrink-0 flex items-center justify-center overflow-hidden">
                        <?php 
                        $supplierLogo = $supplier['logo'] ?? '';
                        $supplierLogoUrl = !empty($supplierLogo) ? \App\Helpers\Uploader::imageUrl($supplierLogo) : '';
                        ?>
                        <?php if (!empty($supplierLogoUrl)): ?>
                            <img src="<?= htmlspecialchars($supplierLogoUrl) ?>" alt="<?= $supplierName ?>" class="w-full h-full object-contain rounded-xl" onerror="this.onerror=null;this.parentElement.innerHTML='<div class=\'w-full h-full rounded-xl bg-gradient-to-br from-blue-900 to-teal-800 text-white flex items-center justify-center font-headline font-extrabold text-2xl sm:text-3xl\'><?= strtoupper(substr($supplier['company_name'] ?? 'M', 0, 1)) ?></div>';">
                        <?php else: ?>
                            <div class="w-full h-full rounded-xl bg-gradient-to-br from-blue-900 to-teal-800 text-white flex items-center justify-center font-headline font-extrabold text-2xl sm:text-3xl shadow-inner">
                                <?= strtoupper(substr($supplier['company_name'] ?? 'M', 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <h1 class="font-headline font-extrabold text-xl sm:text-2xl text-on-surface tracking-tight">
                                <?= $supplierName ?>
                            </h1>
                            <span class="material-symbols-outlined text-teal-600 text-[22px]" title="Government & Platform Verified Indian Manufacturer">verified</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Direct Manufacturer
                            </span>
                        </div>
                        <div class="flex items-center gap-2 text-xs text-outline flex-wrap">
                            <span class="font-semibold text-teal-800"><?= $businessType ?></span>
                            <span>•</span>
                            <span class="flex items-center gap-0.5">
                                <span class="material-symbols-outlined text-[15px] text-blue-700">location_on</span>
                                <?= $cityName ?><?= ($cityName && $stateName) ? ', ' : '' ?><?= $stateName ?><?= ($stateName && $countryName) ? ', ' : '' ?><?= $countryName ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Direct Chat / RFQ Action Buttons -->
                <div class="flex items-center gap-2.5 shrink-0 flex-wrap">
                    <?php if ($isOwnSupplier): ?>
                        <a href="<?= $baseUrl ?>/supplier/profile" class="px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-950 text-white font-headline font-bold text-xs shadow-md transition-all flex items-center gap-2 transform hover:scale-[1.02]">
                            <span class="material-symbols-outlined text-[18px]">edit</span>
                            <span>Edit My Factory Profile</span>
                        </a>
                    <?php else: ?>
                        <button type="button" onclick="openProductChat({supplier_id: <?= $supplierId ?>, supplier_name: '<?= htmlspecialchars(addslashes($supplier['company_name'] ?? 'Supplier')) ?>'})" class="px-5 py-2.5 rounded-xl bg-blue-900 hover:bg-blue-950 text-white font-headline font-bold text-xs shadow-md transition-all flex items-center gap-2 transform hover:scale-[1.02] cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            <span>CHAT WITH SUPPLIER</span>
                        </button>
                    <?php endif; ?>
                    <a href="#factoryProducts" class="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold text-xs transition-colors shadow-2xs flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                        <span>View Products (<?= $productCount ?>)</span>
                    </a>
                </div>
            </div>

            <!-- Credibility & Trust Bar -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-6 border-t border-surface-container text-xs">
                <div class="p-3 bg-slate-50/70 rounded-xl border border-slate-200/70">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block mb-0.5">Response SLA</span>
                    <div class="font-bold text-slate-900 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-teal-600">bolt</span>
                        <span>&lt; 2.4 Hours Response</span>
                    </div>
                </div>
                <div class="p-3 bg-slate-50/70 rounded-xl border border-slate-200/70">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block mb-0.5">Pricing Model</span>
                    <div class="font-bold text-slate-900 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-blue-700">payments</span>
                        <span>Direct Factory (0% Markup)</span>
                    </div>
                </div>
                <div class="p-3 bg-slate-50/70 rounded-xl border border-slate-200/70">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block mb-0.5">Verification Status</span>
                    <div class="font-bold text-teal-800 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-teal-600">verified_user</span>
                        <span>Govt & GST Audited</span>
                    </div>
                </div>
            </div>

            <!-- Dynamic Supplier Certification Tags -->
            <?php if (!empty($supplierTags)): ?>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2 flex-wrap">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Certifications & Audits:</span>
                    <?php foreach ($supplierTags as $tag): ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-50 text-teal-800 border border-teal-200 text-xs font-semibold" title="<?= htmlspecialchars($tag['description'] ?? '') ?>">
                            <?php 
                            $tIcon = trim($tag['icon'] ?? 'verified');
                            $isTagImg = (str_starts_with($tIcon, '/') || str_starts_with($tIcon, 'http') || str_contains($tIcon, '.'));
                            if ($isTagImg): ?>
                                <img src="<?= htmlspecialchars(\App\Core\Response::formatImageUrl($tIcon)) ?>" class="w-3.5 h-3.5 object-contain rounded" alt="">
                            <?php else: ?>
                                <span class="material-symbols-outlined text-[15px] text-teal-600"><?= htmlspecialchars($tIcon ?: 'verified') ?></span>
                            <?php endif; ?>
                            <span><?= htmlspecialchars($tag['name']) ?></span>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Description / Address if available -->
            <?php if (!empty($supplier['description']) || $address): ?>
                <div class="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-600 space-y-1">
                    <?php if (!empty($supplier['description'])): ?>
                        <p class="leading-relaxed"><?= nl2br(htmlspecialchars($supplier['description'])) ?></p>
                    <?php endif; ?>
                    <?php if ($address): ?>
                        <div class="flex items-center gap-1.5 text-slate-500 pt-1">
                            <span class="material-symbols-outlined text-[15px]">apartment</span>
                            <span>Facility: <?= $address ?>, <?= $cityName ?>, <?= $stateName ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- FACTORY PRODUCTS CATALOG SECTION -->
        <div id="factoryProducts" class="space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-surface-container">
                <div>
                    <h2 class="font-headline font-extrabold text-lg text-on-surface">Factory Product Catalog</h2>
                    <p class="text-xs text-outline">All products certified, quality-tested, and manufactured by <?= $supplierName ?>.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-900 font-bold text-xs">
                    <?= $productCount ?> Published <?= $productCount === 1 ? 'Product' : 'Products' ?>
                </span>
            </div>

            <?php if (empty($products)): ?>
                <div class="bg-white rounded-2xl border border-surface-container p-12 text-center text-slate-400 space-y-3 shadow-xs">
                    <span class="material-symbols-outlined text-[48px] text-slate-300">inventory_2</span>
                    <h4 class="font-headline font-bold text-base text-slate-700">No Published Products Currently Listed</h4>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto">This manufacturer is currently updating their production catalog or setting up private OEM supply contracts.</p>
                    <div class="pt-2">
                        <?php if ($isOwnSupplier): ?>
                            <a href="<?= $baseUrl ?>/supplier/products/add" class="px-4 py-2 rounded-xl bg-blue-900 hover:bg-blue-950 text-white font-bold text-xs inline-flex items-center gap-1.5 shadow-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]">add_circle</span>
                                <span>Add Products to Your Catalog</span>
                            </a>
                        <?php else: ?>
                            <button type="button" onclick="openProductChat({supplier_id: <?= $supplierId ?>, supplier_name: '<?= htmlspecialchars(addslashes($supplier['company_name'] ?? 'Supplier')) ?>'})" class="px-4 py-2 rounded-xl bg-blue-900 hover:bg-blue-950 text-white font-bold text-xs inline-flex items-center gap-1.5 shadow-xs transition-colors">
                                <span class="material-symbols-outlined text-[16px]">chat</span>
                                <span>Send Custom RFQ to Factory</span>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <?php
                    $currentUser = \App\Helpers\Session::get('auth_user');
                    $buyerSortIds = [];
                    if ($currentUser && ($currentUser['role'] ?? '') === 'BUYER') {
                        try {
                            $buyerSortIds = \App\Models\BuyerFavourite::getBuyerSortProductIds((int)$currentUser['id']);
                        } catch (\Throwable $e) {
                            $buyerSortIds = [];
                        }
                    }
                ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php foreach ($products as $p): ?>
                        <?php 
                            $imgSrc = \App\Helpers\Uploader::imageUrl($p['primary_image'] ?? null);
                            $minPrice = (float)($p['min_price'] ?? $p['price'] ?? 0);
                            $maxPrice = (float)($p['max_price'] ?? $minPrice);
                            $moqQty = (int)($p['moq_quantity'] ?? 1);
                            $moqUnit = htmlspecialchars($p['moq_unit_name'] ?? $p['moq_unit_symbol'] ?? 'units');
                            $isItemOwned = ($isOwnSupplier || \App\Models\Supplier::isOwnedByCurrentSupplier($p));
                            $prodSlug = htmlspecialchars($p['slug'] ?? (string)$p['id']);
                            $prodUrl = $baseUrl . '/product/' . $prodSlug;
                            $inSort = in_array((int)$p['id'], $buyerSortIds, true);
                        ?>
                        <div class="bg-white rounded-2xl border border-surface-container shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col justify-between group">
                            <!-- Image Container -->
                            <div class="relative w-full h-56 bg-white border-b border-slate-100 overflow-hidden p-3">
                                <a href="<?= $prodUrl ?>" class="w-full h-full flex items-center justify-center">
                                    <img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($p['name'] ?? $p['title']) ?>" onerror="window.handleImageError ? window.handleImageError(this, '<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.jpg') : (this.onerror=null, this.src='<?= htmlspecialchars($baseUrl) ?>/assets/images/logo.jpg');" class="max-w-full max-h-full w-full h-full object-contain group-hover:scale-105 transition-transform duration-300">
                                </a>

                                <div class="absolute top-3 right-3 flex items-center gap-1.5 z-10">
                                    <span class="px-2 py-0.5 rounded-md bg-blue-700 text-white font-mono text-[10px] font-bold shadow-sm">
                                        OEM / ODM
                                    </span>
                                    <button type="button" 
                                        data-product-sort-id="<?= (int)$p['id'] ?>"
                                        onclick="toggleSortProduct(<?= (int)$p['id'] ?>, this)" 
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
                                        <?= htmlspecialchars($p['category_name'] ?? 'Sports Gear') ?>
                                    </div>
                                    <h3 class="font-headline font-bold text-sm text-on-surface line-clamp-2 mb-2 group-hover:text-blue-700 transition-colors">
                                        <a href="<?= $prodUrl ?>"><?= htmlspecialchars($p['name'] ?? $p['title']) ?></a>
                                    </h3>

                                    <!-- Price Range -->
                                    <div class="mt-2 mb-3">
                                        <div class="font-headline font-extrabold text-base text-blue-900">
                                            $<?= number_format($minPrice, 2) ?>
                                            <?php if ($maxPrice > $minPrice): ?>
                                                - $<?= number_format($maxPrice, 2) ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="flex items-center gap-3 text-xs text-outline mt-1 font-medium">
                                            <span>MOQ: <strong class="text-on-surface"><?= $moqQty ?> <?= $moqUnit ?></strong></span>
                                            <span>•</span>
                                            <span><?= htmlspecialchars($p['country_name'] ?? 'India') ?></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer CTAs (50% Shortlist / 50% Chat Now) -->
                                <div class="pt-3 border-t border-surface-container grid grid-cols-2 gap-2">
                                    <?php if ($isItemOwned): ?>
                                        <a href="<?= $baseUrl ?>/supplier/products/edit/<?= (int)$p['id'] ?>" class="w-full py-2 text-center rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-900 text-xs font-bold transition-colors inline-flex items-center justify-center gap-1.5" title="Manage / Edit Product in Supplier Portal">
                                            <span class="material-symbols-outlined text-[15px]">edit</span>
                                            <span>Manage / Edit</span>
                                        </a>
                                        <a href="<?= $prodUrl ?>" class="w-full py-2 text-center rounded-xl border border-surface-container hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors inline-flex items-center justify-center gap-1.5" title="View Public Page">
                                            <span class="material-symbols-outlined text-[15px]">visibility</span>
                                            <span>View Public</span>
                                        </a>
                                    <?php else: ?>
                                        <!-- Button 1: Shortlist -->
                                        <button type="button" 
                                            data-product-sort-id="<?= (int)$p['id'] ?>"
                                            onclick="toggleSortProduct(<?= (int)$p['id'] ?>, this)" 
                                            class="sort-footer-btn w-full py-2 text-center rounded-xl <?= $inSort ? 'bg-blue-50 text-blue-900 border border-blue-400' : 'bg-surface-container-low hover:bg-surface-container-high text-blue-900 border border-slate-200/80' ?> text-xs font-bold transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs" 
                                            title="<?= $inSort ? 'In Sort List' : 'Add to Sort' ?>">
                                            <span class="material-symbols-outlined text-[15px] <?= $inSort ? 'text-blue-900 font-bold' : 'text-blue-900' ?>"><?= $inSort ? 'check' : 'playlist_add' ?></span>
                                            <span class="sort-btn-text"><?= $inSort ? 'In Sort List' : 'Shortlist' ?></span>
                                        </button>

                                        <!-- Button 2: Chat Now -->
                                        <button type="button" onclick="openProductChat(<?= htmlspecialchars(json_encode([
                                            'id' => (int)$p['id'],
                                            'product_id' => (int)$p['id'],
                                            'supplier_id' => $supplierId,
                                            'title' => $p['name'] ?? $p['title'] ?? '',
                                            'name' => $p['name'] ?? $p['title'] ?? '',
                                            'primary_image' => $p['primary_image'] ?? '',
                                            'min_price' => $minPrice,
                                            'max_price' => $maxPrice,
                                            'moq_quantity' => $moqQty,
                                            'supplier_name' => $supplier['company_name'] ?? 'Verified Factory'
                                        ])) ?>)" class="w-full py-2 text-center rounded-xl bg-blue-900 hover:bg-blue-950 text-white text-xs font-bold transition-colors inline-flex items-center justify-center gap-1.5 cursor-pointer shadow-xs">
                                            <span class="material-symbols-outlined text-[16px]">chat</span>
                                            <span>Chat Now</span>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>
