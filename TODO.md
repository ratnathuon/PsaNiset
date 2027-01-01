# Marketplace Build TODO

This plan turns the current marketplace prototype into a working student marketplace. Complete the phases in order; payment work depends on real listings, orders, and ownership rules.

## Phase 1 - Decide the MVP rules

- [x] Confirm the recommended decisions below as the MVP defaults.

### Recommended MVP decisions

- **Checkout scope:** One order is for one seller. Keep other sellers' items in the cart and let the buyer check out one seller group at a time. This matches one meetup location and schedule per checkout.
- **Listing types:** Support sale, free, and swap, matching the current prototype. Sale requires a price; free has a zero price; swap requires a short "Looking for" description. Treat each listing as one item for the MVP.
- **Currencies:** Support USD and KHR. Every listing has exactly one currency. A checkout can contain only one currency; show other-currency items as a separate checkout group. Store amounts as integers in the currency's smallest unit (USD cents or whole KHR), and format them on the server.
- **Student verification:** Anyone can browse. Require a verified account to publish listings, contact sellers, or place orders. Start with verified email plus a student verification step; show a student-verified badge only after that step. Keep a manual review path for students whose school email cannot be verified automatically.
- **Pickup and cancellation:** Use public campus meetup locations and agreed time slots; don't collect or display home addresses. Let either side cancel before handover. If money has been collected, show the order as awaiting refund until the provider confirms it.
- **Reservation timing:** Reserve the listing when an order is submitted. Give the seller two hours to accept; if they don't, cancel the order and release the listing. Once accepted, hold it until the scheduled meetup, with a maximum 48-hour hold. Expired or cancelled orders return the listing to available.
- **Sold rules:** Seller can mark an available listing sold if it was sold elsewhere. Completing an on-platform handover marks it sold automatically. If a listing is reserved, the seller must cancel that order first, with a clear notice to the buyer.
- **Deletion:** Archive listings by default. Preserve listing and price snapshots on orders. Allow permanent deletion only when the listing has no order history.

**Done when:** the defaults are confirmed or edited, and the resulting rules match the create-listing and checkout UX.

## Phase 2 - Add database-backed listings

- [x] Create a `listings` table related to the owning user.
- [x] Store title, slug, description, category, condition, listing type, price, currency, campus, pickup details, and status.
- [x] Add a listing photos table and model for stored file paths. Add upload validation with the create/edit flow in Phase 3.
- [x] Add listing model relationships. Add create/edit validation requests in Phase 3.
- [x] Replace `MarketplaceController::catalog()` hard-coded data with database queries.
- [x] Keep useful sample data in a seeder for local development.
- [x] Show only public, available listings in marketplace browse and search results.

**Done when:** marketplace cards and detail pages come from persisted listings and filters still work.

## Phase 3 - Create and manage personal listings

- [x] Add authenticated create, edit, update, archive/delete, and mark-sold routes.
- [x] Add a seller-owned listing policy; reject edits and actions on another user's listing.
- [x] Build a create/edit form with title, description, category, condition, type, price, currency, campus, pickup area, and photos.
- [x] Validate image type and size; remove replaced images safely.
- [x] Add a **My Listings** page with Available, Reserved, Sold, Draft, and Archived sections.
- [x] Add clear confirmation before marking sold or archiving a listing.
- [x] Store student verification as `users.student_verified_at`, require it to publish outside local/testing, and add a console command for manual review approval.

**Done when:** a signed-in seller can create, edit, find, and safely close only their own listings.

## Phase 4 - Availability and reservations

- [x] Use listing states: draft, available, reserved, sold, and archived.
- [x] Display state on listing cards and detail pages; disable purchase actions for unavailable items.
- [x] Prevent sellers from marking a listing sold while it has an active reservation/order.
- [x] Reserve an available listing atomically when checkout starts.
- [x] Give reservations an expiry and restore availability if checkout expires or is cancelled.
- [x] Prevent duplicate purchase/reservation when two buyers act at the same time.

**Done when:** only available items can be reserved and one listing cannot be reserved by two buyers concurrently.

## Phase 5 - Contact sellers through Telegram

- [x] Add an optional Telegram username to the seller profile, with a clear privacy choice.
- [x] Validate and normalize the username (store without the leading `@`).
- [x] Replace the current fake “Message seller” form with a Telegram link that pre-fills a question and listing link.
- [x] Open Telegram safely in a new tab and provide a copy-listing-link fallback.
- [x] Explain that the buyer must send the message in Telegram; don’t show a false “message sent” confirmation.

**Done when:** a buyer can open a real seller chat from a listing without exposing a phone number.

## Phase 6 - Server-backed cart and orders

- [x] Require sign-in before checkout.
- [x] Submit listing IDs to Laravel for single-item listings; reload price, currency, ownership, and availability from the database.
- [x] Do not trust price or seller data from browser `localStorage`.
- [x] Create an order and order items in a database transaction.
- [x] Store meetup details and buyer/seller references on the order.
- [x] Check out one seller and one currency group at a time; leave other cart groups in the cart.
- [x] Add buyer and seller order views with state, items, meetup details, and clear next actions.
- [x] Require buyer and seller handover confirmation before completing the order and marking listings sold.
- [x] Replace the fake localStorage confirmation with an order page loaded from the server.

**Done when:** refreshing or changing browsers doesn’t lose an order, and order totals are calculated on the server.

## Phase 7 - Payment decision and integration

- [x] Choose marketplace-collected PayWay payments for the online path; do not describe this as escrow or promise seller payout until provider settlement terms are confirmed.
- [ ] Confirm provider onboarding, supported currencies, fees, payout options, sandbox access, and webhook requirements.
- [x] Add a payments record separate from order status.
- [x] Create the payment on the server using an amount and currency taken from the stored order.
- [x] Verify the provider callback/server transaction status before marking a payment successful.
- [x] Make callback handling idempotent and validate order, amount, currency, and provider transaction ID.
- [x] Handle pending, paid, failed, expired, cancelled, and refunded states in the UI.
- [x] Never mark an order paid from a browser redirect or button click alone.
- [x] Keep paid-order cancellations in refund-pending state until PayWay confirms the refund.
- [x] Keep cash-on-meetup available while online payment is configured.

**Done when:** sandbox payments complete and fail safely, and the order page reflects server-verified payment status.

## Phase 8 - Quality and launch readiness

- [x] Add feature coverage for listing ownership, validation, availability, reservation expiry, and checkout totals.
- [x] Add payment callback tests for valid, duplicate, invalid, and mismatched notifications.
- [x] Improve keyboard access and add accessible validation summaries, empty states, and checkout loading feedback.
- [ ] Visually check mobile layouts at phone and tablet widths in a browser.
- [x] Confirm secrets remain in environment config and are not committed.
- [x] Write short seller/buyer instructions for meetup safety, cancellation, and disputes.

**Done when:** the core buyer and seller journeys work from registration through handover, including failure and cancellation paths.
