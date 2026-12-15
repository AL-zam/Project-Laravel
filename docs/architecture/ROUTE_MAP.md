# Peta Route Permanen (ROUTE_MAP) — SIP-IB

Dokumen ini menetapkan kontrak **nama route permanen** di seluruh aplikasi SIP-IB agar seluruh view Blade, controller, redirect, dan automated test memakai nama route yang seragam (konsep **C10: Route bernama**).

> **Aturan penting:**
> - View tidak boleh menulis URL mentah (mis. `/client/master/items`); selalu gunakan `route('client.master.items.index')`.
> - Route `preview.*` di `routes/web.php` hanya sementara saat pengembangan tampilan dan akan dihapus setelah semua view tersambung ke route permanen.
> - Redirect tamu (middleware `auth`) diarahkan ke `public.login`.

---

## 1. Route Publik & Autentikasi (`routes/public-pages.php` / `routes/auth.php`)

| Nama Route | Method | URL | Middleware | Controller / Aksi | FR Terkait |
| --- | --- | --- | --- | --- | --- |
| `public.home` | `GET` | `/` | — | `PublicPageController@home` | — |
| `public.login` | `GET` | `/login` | `guest` | `LoginController@show` | `FR-AUTH-01` |
| `public.login.submit` | `POST` | `/login` | `guest`, `throttle:6,1` | `LoginController@store` | `FR-AUTH-01` |
| `public.register` | `GET` | `/register` | `guest` | `RegisterClientController@show` | `FR-REG-01` |
| `public.register.submit` | `POST` | `/register` | `guest`, `throttle:5,1` | `RegisterClientController@store` | `FR-REG-01` |
| `public.logout` | `POST` | `/logout` | `auth` | `LogoutController@__invoke` | `FR-AUTH-02` |

---

## 2. Route Admin Platform (`routes/platform.php`)

Prefix URL: `/platform` | Prefix nama: `platform.`  
Middleware grup: `['auth', 'user.active', 'role:Admin Platform']`

| Nama Route | Method | URL | Controller / Aksi | FR Terkait |
| --- | --- | --- | --- | --- |
| `platform.dashboard` | `GET` | `/platform` | `Platform\DashboardController@__invoke` | `FR-TEN-02` |
| `platform.clients.index` | `GET` | `/platform/clients` | `Platform\ClientController@index` | `FR-TEN-02` |
| `platform.clients.show` | `GET` | `/platform/clients/{client}` | `Platform\ClientController@show` | `FR-TEN-02` |
| `platform.clients.status` | `PATCH` | `/platform/clients/{client}/status` | `Platform\ClientController@updateStatus` | `FR-TEN-01` |

> **Catatan keamanan:** ID client pada `platform.clients.status` diambil dari parameter route `{client}`, bukan dari body form, dan perubahan status wajib dicatat melalui `AuditLogService`.

---

## 3. Route Admin Client (`routes/client.php`)

Prefix URL: `/client` | Prefix nama: `client.`  
Middleware grup: `['auth', 'user.active', 'client.active', 'role:Admin Client', 'client.context']`

### 3.1 Dashboard & Akun (O2 & O1)

| Nama Route | Method | URL | Controller / Aksi | FR Terkait |
| --- | --- | --- | --- | --- |
| `client.dashboard` | `GET` | `/client` | `Client\DashboardController@__invoke` | `FR-INV-08` |
| `client.account.edit` | `GET` | `/client/account` | `Client\AccountController@edit` | `FR-AUTH-03` |
| `client.account.update` | `PUT` | `/client/account` | `Client\AccountController@update` | `FR-AUTH-03` |

### 3.2 Master Data (O2 — Prefix `/client/master`, nama `client.master.`)

| Modul | Nama Route | Method | URL | Controller / Aksi | FR Terkait |
| --- | --- | --- | --- | --- | --- |
| **Kategori** | `client.master.categories.index` | `GET` | `/client/master/categories` | `CategoryController@index` | `FR-MST-01` |
| | `client.master.categories.create` | `GET` | `/client/master/categories/create` | `CategoryController@create` | `FR-MST-01` |
| | `client.master.categories.store` | `POST` | `/client/master/categories` | `CategoryController@store` | `FR-MST-01` |
| | `client.master.categories.edit` | `GET` | `/client/master/categories/{category}/edit` | `CategoryController@edit` | `FR-MST-01` |
| | `client.master.categories.update` | `PUT` | `/client/master/categories/{category}` | `CategoryController@update` | `FR-MST-01` |
| | `client.master.categories.status` | `PATCH` | `/client/master/categories/{category}/status` | `CategoryController@toggleStatus` | `FR-MST-01` |
| **Satuan** | `client.master.units.index` | `GET` | `/client/master/units` | `UnitController@index` | `FR-MST-02` |
| | `client.master.units.create` | `GET` | `/client/master/units/create` | `UnitController@create` | `FR-MST-02` |
| | `client.master.units.store` | `POST` | `/client/master/units` | `UnitController@store` | `FR-MST-02` |
| | `client.master.units.edit` | `GET` | `/client/master/units/{unit}/edit` | `UnitController@edit` | `FR-MST-02` |
| | `client.master.units.update` | `PUT` | `/client/master/units/{unit}` | `UnitController@update` | `FR-MST-02` |
| | `client.master.units.status` | `PATCH` | `/client/master/units/{unit}/status` | `UnitController@toggleStatus` | `FR-MST-02` |
| **Merek** | `client.master.brands.index` | `GET` | `/client/master/brands` | `BrandController@index` | `FR-MST-04` |
| | `client.master.brands.create` | `GET` | `/client/master/brands/create` | `BrandController@create` | `FR-MST-04` |
| | `client.master.brands.store` | `POST` | `/client/master/brands` | `BrandController@store` | `FR-MST-04` |
| | `client.master.brands.edit` | `GET` | `/client/master/brands/{brand}/edit` | `BrandController@edit` | `FR-MST-04` |
| | `client.master.brands.update` | `PUT` | `/client/master/brands/{brand}` | `BrandController@update` | `FR-MST-04` |
| | `client.master.brands.status` | `PATCH` | `/client/master/brands/{brand}/status` | `BrandController@toggleStatus` | `FR-MST-04` |
| **Barang** | `client.master.items.index` | `GET` | `/client/master/items` | `ItemController@index` | `FR-MST-03`, `FR-MST-05` |
| | `client.master.items.create` | `GET` | `/client/master/items/create` | `ItemController@create` | `FR-MST-03` |
| | `client.master.items.store` | `POST` | `/client/master/items` | `ItemController@store` | `FR-MST-03` |
| | `client.master.items.show` | `GET` | `/client/master/items/{item}` | `ItemController@show` | `FR-MST-03` |
| | `client.master.items.edit` | `GET` | `/client/master/items/{item}/edit` | `ItemController@edit` | `FR-MST-03` |
| | `client.master.items.update` | `PUT` | `/client/master/items/{item}` | `ItemController@update` | `FR-MST-03` |
| | `client.master.items.status` | `PATCH` | `/client/master/items/{item}/status` | `ItemController@toggleStatus` | `FR-MST-03` |

### 3.3 Gudang & Inventaris (O2: Gudang, O3: Mutasi Stok, O1: Riwayat & Monitoring)

Prefix URL: `/client/inventory` | Prefix nama: `client.inventory.`

| Modul | Nama Route | Method | URL | PIC | FR Terkait |
| --- | --- | --- | --- | --- | --- |
| **Gudang** | `client.inventory.warehouses.index` | `GET` | `/client/inventory/warehouses` | O2 | `FR-WHS-01` |
| | `client.inventory.warehouses.create` | `GET` | `/client/inventory/warehouses/create` | O2 | `FR-WHS-01` |
| | `client.inventory.warehouses.store` | `POST` | `/client/inventory/warehouses` | O2 | `FR-WHS-01` |
| | `client.inventory.warehouses.edit` | `GET` | `/client/inventory/warehouses/{warehouse}/edit` | O2 | `FR-WHS-01` |
| | `client.inventory.warehouses.update` | `PUT` | `/client/inventory/warehouses/{warehouse}` | O2 | `FR-WHS-01` |
| | `client.inventory.warehouses.status` | `PATCH` | `/client/inventory/warehouses/{warehouse}/status` | O2 | `FR-WHS-01` |
| **Stok per Gudang** | `client.inventory.balances.index` | `GET` | `/client/inventory/balances` | O3 | `FR-WHS-02` |
| **Stok Awal** | `client.inventory.opening.index` / `.store` | `GET` / `POST` | `/client/inventory/opening` | O3 | `FR-INV-01` |
| **Barang Masuk** | `client.inventory.stock-in.index` / `.store` | `GET` / `POST` | `/client/inventory/stock-in` | O3 | `FR-INV-02` |
| **Barang Keluar** | `client.inventory.stock-out.index` / `.store` | `GET` / `POST` | `/client/inventory/stock-out` | O3 | `FR-INV-03` |
| **Transfer** | `client.inventory.transfers.index` / `.store` | `GET` / `POST` | `/client/inventory/transfers` | O3 | `FR-INV-04` |
| **Adjustment** | `client.inventory.adjustments.index` / `.store` | `GET` / `POST` | `/client/inventory/adjustments` | O3 | `FR-INV-05` |
| **Stock Opname** | `client.inventory.opnames.index` / `.create` / `.store` / `.show` | `GET` / `POST` | `/client/inventory/opnames` | O3 | `FR-INV-06` |
| | `client.inventory.opnames.confirm` | `POST` | `/client/inventory/opnames/{opname}/confirm` | O3 | `FR-INV-06` |
| | `client.inventory.opnames.cancel` | `POST` | `/client/inventory/opnames/{opname}/cancel` | O3 | `FR-INV-06` |
| **Riwayat Stok** | `client.inventory.history.index` | `GET` | `/client/inventory/history` | O1 | `FR-INV-07` |
| **Monitoring Min** | `client.inventory.monitoring.index` | `GET` | `/client/inventory/monitoring` | O1 | `FR-INV-08` |

### 3.4 Laporan (O1 — Prefix `/client/reports`, nama `client.reports.`)

| Nama Route | Method | URL | FR Terkait |
| --- | --- | --- | --- |
| `client.reports.stock` | `GET` | `/client/reports/stock` | `FR-RPT-01`, `FR-RPT-05` |
| `client.reports.movements` | `GET` | `/client/reports/movements` | `FR-RPT-02`, `FR-RPT-05` |
| `client.reports.item-history` | `GET` | `/client/reports/item-history` | `FR-RPT-03`, `FR-RPT-05` |
| `client.reports.warehouses` | `GET` | `/client/reports/warehouses` | `FR-RPT-04`, `FR-RPT-05` |

---

## 4. Konvensi Role & Status

- **Role (`tb_users.role`):** `'Admin Platform'` dan `'Admin Client'` (persis sesuai SRS).
- **Status aktif/nonaktif:** gunakan tombol `PATCH` dengan konfirmasi (bukan `DELETE` keras) untuk client, kategori, satuan, merek, barang, dan gudang agar histori transaksi tetap utuh.
