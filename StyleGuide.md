# STYLE GUIDE
# Event Management & Scheduling System

**Design System:** Deep Olive & Electric Lime
**Document Version:** 2.0
**Status:** Approved Design Direction
**Last Updated:** December 2026
**Frontend:** Blade + Tailwind CSS v4 + Alpine.js

---

# 1. DESIGN PHILOSOPHY

## 1.1 Design Direction

The application uses a **Deep Olive & Electric Lime** visual identity inspired by the supplied UI reference (`referensi ui.jpg`).

The design pairs deep obsidian-olive operational surfaces with high-contrast Electric Lime hero cards, pill-shaped interactive controls, geometric sans-serif typography, and tabular numeric precision.

The interface should communicate:

- Professionalism.
- Modernity.
- High visual clarity and contrast.
- Reliability.
- Simplicity.
- Operational efficiency.

The application must look like a modern, cohesive event management platform rather than a generic admin template.

## 1.2 Core Design Principles

### A. Deep Olive & Electric Lime Contrast

Deep obsidian olive forms the calm, focused operational canvas, while Electric Lime highlights primary actions, active navigation states, and key summary/hero surfaces.

Use Electric Lime for:
- Primary buttons (pill-shaped).
- Active sidebar navigation pills.
- Public hero and CTA banners.
- Auth aside panel.
- Highlighted primary dashboard stat card and key numeric callouts.

### B. Clear Visual Hierarchy

Every page must have a clear information hierarchy.

Prioritize:
1. Page title.
2. Primary action.
3. Important information.
4. Supporting information.
5. Secondary actions.

### C. Minimalist Interface

Avoid unnecessary decoration, excessive gradients, excessive shadows, and oversized components.

Every visual element must have a functional purpose.

### D. Consistent Components

All pages must use the same design tokens and component patterns.

Do not create different button, input, card, or table styles independently for different modules.

### E. Functional Elegance

Aesthetic quality must not reduce usability.

Forms, tables, calendars, and operational dashboards must remain easy to read and interact with.

---

# 2. COLOR SYSTEM

## 2.1 Primary Brand Palette

The following colors are derived from `resources/css/app.css` and `referensi ui.jpg`.

| Token | Hex | Purpose |
|---|---|---|
| Obsidian Olive (`--color-midnight`) | `#091004` | Deep application background & dark text on lime |
| Elevated Olive (`--color-bg-elevated`) | `#0E1707` | Sidebar, table headers, and input backgrounds |
| Electric Lime (`--color-lime`) | `#B8EC2C` | Primary buttons, active navigation, focus rings |
| Bright Lime (`--color-lime-bright`) | `#D7F970` | Hover highlights, links, key metrics, and gradient end |
| Soft Lime (`--color-lime-soft`) | `#E4FA8D` | Highlighted prices and secondary lime accents |
| Deep Lime (`--color-lime-deep`) | `#86B817` | Pressed/deeper lime accent |
| Olive Slate (`--color-slate`) | `#748469` | Muted labels, metadata, and table headers |

These color values must be centralized in `:root` inside `resources/css/app.css` and reused throughout the application.

## 2.2 Neutral Palette

Additional neutral olive colors are used for readability and surface separation.

| Token | Hex | Purpose |
|---|---|---|
| Text Primary (`--color-text`) | `#F5F9ED` | Main text on dark surfaces |
| Text Secondary (`--color-text-secondary`) | `#A6B59B` | Secondary text and descriptions |
| Text Muted (`--color-slate`) | `#748469` | Supporting text and uppercase labels |
| Text on Lime (`--color-on-lime`) | `#091004` | High-contrast text on lime surfaces |
| Border (`--color-border`) | `#263819` | Standard component borders |
| Border Strong (`--color-border-strong`) | `#395326` | Interactive/secondary button and modal borders |
| Surface (`--color-surface`) | `#121C0A` | Main card surface |
| Surface Elevated (`--color-surface-raised`) | `#18250E` | Elevated card, secondary button, and modal surface |
| Surface Interactive (`--color-surface-hover`) | `#213214` | Hover and interactive surfaces |

## 2.3 Color Usage Rules

### Obsidian Olive — `#091004`

Used for:
- Main application background.
- High-contrast text and dark CTA buttons on Electric Lime surfaces.
- Calendar outside-month cells and media containers.

### Elevated Olive — `#0E1707`

Used for:
- Main sidebar background.
- Input field backgrounds.
- Table header rows (`thead`).

### Electric Lime & Bright Lime — `#B8EC2C` / `#D7F970`

Used for:
- Primary pill buttons.
- Active sidebar link pill (`--gradient-lime`).
- Public hero and CTA banners (`--gradient-lime-card`).
- Auth aside panel.
- Highlighted first dashboard stat card.
- Text links (`.management-link`, `.text-link`) and key numeric totals.

### Olive Slate — `#748469`

Used for:
- Sidebar section labels.
- Table column headers.
- Metadata and supporting labels.

## 2.4 Color Distribution

Recommended approximate visual distribution:

- 60% Obsidian Olive (`#091004`, `#0E1707`) and dark surfaces (`#121C0A`).
- 20% Neutral olive text, borders, and elevated surfaces (`#18250E`, `#263819`).
- 15% Electric Lime & Bright Lime (`#B8EC2C`, `#D7F970`) for hero/featured cards, primary buttons, and active states.
- 5% Semantic status indicators.

These percentages are visual guidelines, not strict CSS constraints.

## 2.5 Semantic Colors

Operational status colors must remain distinguishable from brand colors.

| Status | Color | Hex (Text / Bg / Border) |
|---|---|---|
| Success / Completed | Green | `#4ADE80` / `#122D15` / `#1F4D25` |
| Warning / Pending | Yellow | `#FACC15` / `#2E2409` / `#4E3D10` |
| Error / Rejected | Red | `#F87171` / `#341313` / `#5B2020` |
| Information / In Progress | Blue | `#60A5FA` / `#112536` / `#1D3F5C` |
| Neutral / Cancelled | Sage Gray | `#C4D1B8` / `#1D2716` / `#2E3E23` |

Status badges must have both readable text and a distinguishing color.

Never communicate status using color alone.

---

# 3. TYPOGRAPHY SYSTEM

## 3.1 Font Families

The application uses a unified geometric sans-serif font stack.

### Display & Interface Font: Plus Jakarta Sans (with DM Sans fallback)

Purpose:
- Hero and page headings (`700–800` weight, tight tracking `-0.025em` to `-0.03em`).
- Section and card headings (`700` weight).
- Body text, navigation, buttons, forms, data tables, and dashboard statistics.

Character:
- Modern.
- Geometric.
- Crisp and high-legibility.
- Clean numeric alignment (`font-variant-numeric: tabular-nums` for prices, dates, times, and counts).

## 3.2 Typography Hierarchy

| Element | Font | Size | Weight |
|---|---|---|---|
| Hero Heading | Plus Jakarta Sans | 38–70px (`clamp(2.4rem, 5.5vw, 4.4rem)`) | Extrabold (800) |
| Page Heading | Plus Jakarta Sans | 30–38px (`clamp(1.85rem, 3vw, 2.35rem)`) | Bold (700) |
| Section Heading | Plus Jakarta Sans | 19px | Bold (700) |
| Card Heading | Plus Jakarta Sans | 16–20px | Bold (700) |
| Body | Plus Jakarta Sans | 15px | Regular (400) |
| Supporting Text | Plus Jakarta Sans | 13–14px | Regular/Medium (400–500) |
| Navigation | Plus Jakarta Sans | 14px | Medium/Bold (500–700) |
| Button | Plus Jakarta Sans | 14px | Bold (700) |
| Metadata / Table Header | Plus Jakarta Sans | 11–12px | Bold (700) |

Typography sizes adapt responsively via `clamp()`.

## 3.3 Typography Rules

1. Use `Plus Jakarta Sans` consistently across display and operational UI.
2. Use `font-variant-numeric: tabular-nums` for all prices, schedules, and dashboard counts.
3. Maintain readable line heights (`1.55` for body, `1.05–1.15` for headings).
4. Use uppercase typography only for small section labels and table column headers.
5. Keep high contrast (`#091004` on lime surfaces, `#F5F9ED` on dark olive surfaces).

## 3.4 Font Implementation

Loaded via Google Fonts in `app.blade.php`, `public.blade.php`, and `guest.blade.php`:

- `Plus Jakarta Sans`: weights 400, 500, 600, 700, and 800.
- `DM Sans`: weights 400, 500, 600, and 700 (fallback).

Provide `ui-sans-serif, system-ui, sans-serif` as system fallbacks.

---

# 4. LAYOUT SYSTEM

## 4.1 General Application Layout

The application uses a consistent dark interface across all user roles.

Authenticated pages use:

- Sidebar navigation.
- Top navigation bar.
- Main content container.
- Breadcrumb navigation.
- Page header.
- Content sections.
- Reusable dashboard components.

## 4.2 Sidebar

Sidebar primary color:

`#0E1707` (with `#263819` right border and `--gradient-lime` active pill `#B8EC2C` → `#DDF976` with `#091004` text)

Specifications:

- Fixed positioning on desktop (`264px` width).
- Brand lockup with `.brand-mark-pill` (`34px` rounded square with lime gradient).
- Collapsible navigation when appropriate.
- Responsive drawer on mobile.
- Clear active navigation state.
- Consistent icon and label alignment.
- User profile section near the bottom.
- Logout action separated from primary navigation.

Sidebar navigation must be grouped by functional category.

Suggested structure:

**GENERAL**
- Dashboard.

**EVENT MANAGEMENT**
- Bookings.
- Events.
- Event Schedules.
- Rundown.

**OPERATIONAL**
- Clients.
- Services.
- Crew.
- Assignments.
- Tasks.

**FINANCIAL**
- Payments.

**DOCUMENTATION**
- Gallery.
- Documentations.

**SYSTEM**
- Users.
- Roles & Permissions.
- Reports.
- Settings.

Menu visibility must follow user permissions.

Do not show inaccessible navigation items unless explicitly needed for a disabled-state explanation.

## 4.3 Top Navigation

The top navigation contains:

- Sidebar toggle.
- Breadcrumbs.
- Page context where appropriate.
- Notification indicator.
- User profile menu.
- Logout access.

The top navigation must not compete visually with the page content.

## 4.4 Main Content

Main content should have:

- Consistent horizontal padding.
- Clear page title.
- Optional page description.
- Primary page action.
- Organized content sections.

Recommended desktop content padding: 24–32px.

Recommended mobile content padding: 16px.

---

# 5. SPACING SYSTEM

Use Tailwind's spacing scale consistently.

| Token | Value | Typical Usage |
|---|---|---|
| 1 | 4px | Small icon spacing |
| 2 | 8px | Tight component spacing |
| 3 | 12px | Input and label spacing |
| 4 | 16px | Standard component spacing |
| 5 | 20px | Card internal spacing |
| 6 | 24px | Section spacing |
| 8 | 32px | Large section spacing |
| 10 | 40px | Major layout separation |
| 12 | 48px | Large content separation |

Rules:

- Avoid arbitrary spacing values unless necessary.
- Use consistent padding inside cards.
- Keep form spacing consistent.
- Use larger spacing between major sections than between related components.

---

# 6. BORDER RADIUS AND SHAPE

The application uses generous rounded corners and pill controls inspired by `referensi ui.jpg`.

| Component | Radius |
|---|---|
| Buttons & Sidebar Links | `999px` (Pill) |
| Circular Icon Controls (`.icon-circle`) | `999px` (`42px x 42px`) |
| Brand Mark Pill (`.brand-mark-pill`) | `10px` |
| Input Field | `14px` |
| Task / Payment / Service Choice Tiles | `16px` |
| Standard Card / Surface / Calendar | `20px` |
| Modal & Auth Card | `24px` |
| Public CTA Banner | `28px` |
| Public Hero Banner | `32px` |
| Badge | `999px` (Full rounded) |

---

# 7. SHADOWS AND DEPTH

Use controlled shadows and crisp olive borders to establish visual hierarchy.

Recommended approach:

- Card shadow (`--shadow-card`): `0 12px 32px -16px rgba(0, 0, 0, 0.65)`
- Lime highlight shadow (`--shadow-lime`): `0 10px 28px -10px rgba(184, 236, 44, 0.35)` for primary button hover, active sidebar pill, and featured stat card.
- Translucent sticky headers (`.topbar`, `.public-header`): `backdrop-filter: blur(12px)`.
- Modal backdrop: `rgba(6, 10, 3, 0.78)` with `blur(6px)`.

The overall interface should remain sharp, high-contrast, and uncluttered.

---

# 8. COMPONENT DESIGN SYSTEM

All components must be reusable and consistent.

## 8.1 Buttons

### Primary Button (`.button`)

- Background: Electric Lime (`#B8EC2C`).
- Text: Obsidian Olive (`#091004`).
- Radius: `999px` (pill).
- Font: Plus Jakarta Sans Bold (`700`).
- Hover: Bright Lime (`#D7F970`) with `--shadow-lime`.
- Focus: Visible lime focus ring.

### Secondary Button (`.button-secondary`)

- Background: Surface Elevated (`#18250E`).
- Text: Text Primary (`#F5F9ED`).
- Border: Border Strong (`#395326`).
- Hover: Surface Interactive (`#213214`) with lime border.

### Dark-on-Lime / Warm Button (`.button-warm`)

- Background: Obsidian Olive (`#091004`).
- Text: Bright Lime (`#D7F970`).
- Used on Electric Lime hero and CTA surfaces.

### Danger Button (`.button-danger`)

- Background: `#451212` with `#7F1D1D` border.
- Text: `#FECACA`.

### Circular Icon Button (`.icon-circle`)

- `42px x 42px`, `border-radius: 999px`, `padding: 0`.
- Used for mobile menu triggers and calendar month navigation.

Button sizing:

- Minimum touch height: `44px` (`42px` for `.icon-circle`).

All buttons must include:
- Hover state.
- Focus state.
- Disabled state.
- Loading state when applicable.

## 8.2 Input Fields

Input fields use:

- Elevated Olive background (`#0E1707`).
- Border (`#263819`), hover border (`#395326`).
- Light text (`#F5F9ED`).
- Electric Lime focus indicator (`#B8EC2C` border + soft lime outline).
- Consistent padding (`10px 14px`) and `14px` border radius.

Input states:

- Default.
- Hover.
- Focus.
- Error.
- Disabled.
- Read-only.

Every form field must have a visible label.

Do not rely exclusively on placeholders.

## 8.3 Select and Dropdown

Dropdowns must:

- Use dark elevated surfaces (`#0E1707` / `#18250E`).
- Have clear selected states.
- Support keyboard interaction.
- Provide sufficient contrast.
- Avoid clipping outside the viewport.

## 8.4 Cards

Cards (`.surface.card`) use:

- Surface: `#121C0A`.
- Border: `#263819`.
- Radius: `20px`.
- Padding: `24px`.
- Shadow: `--shadow-card`.
- First `.dashboard-stat` card uses `--gradient-lime-card` with `#091004` text as a visual anchor.

Cards must have clear content hierarchy.

## 8.5 Data Tables

Data tables are a major component of this application.

Requirements:

- Dark table surface.
- Clear header row.
- Consistent row height.
- Subtle horizontal separators.
- Readable data typography.
- Row hover state.
- Pagination.
- Search and filtering.
- Responsive behavior.
- Empty state.
- Loading state.

Tables must not become visually crowded.

Use horizontal scrolling on smaller screens when necessary.

## 8.6 Modal Dialogs

Modal design:

- Dark elevated surface.
- Subtle border.
- Rounded corners.
- Clear title.
- Description where needed.
- Distinct action buttons.
- Close button.
- Appropriate backdrop.

Destructive operations must require confirmation.

## 8.7 Status Badges

Badges use:

- Compact padding.
- Rounded-full shape.
- Readable text.
- Soft semantic background.
- Appropriate text contrast.

Example:

- Pending.
- Confirmed.
- In Progress.
- Completed.
- Rejected.
- Cancelled.

## 8.8 Notifications and Toasts

Notifications must be:

- Compact.
- Clearly readable.
- Non-intrusive.
- Consistent with semantic status colors.

Include:
- Success.
- Error.
- Warning.
- Information.

Avoid excessive animation.

---

# 9. DASHBOARD DESIGN

Each role must have a dedicated dashboard experience.

## 9.1 Admin Dashboard

Purpose: System-wide overview.

Components:

- Total users.
- Total clients.
- Total events.
- Total services.
- Total crew.
- Event statistics.
- Recent activity.
- System overview.

## 9.2 Event Organizer Dashboard

Purpose: Operational event management.

Components:

- Pending bookings.
- Confirmed events.
- Upcoming events.
- Ongoing events.
- Task progress.
- Payment summaries.
- Upcoming schedules.
- Recent booking activity.

The EO dashboard should prioritize actionable information.

## 9.3 Crew Dashboard

Purpose: Personal task and event overview.

Components:

- Assigned events.
- Upcoming assignments.
- Pending tasks.
- In-progress tasks.
- Completed tasks.
- Today's rundown.
- Recent task updates.

## 9.4 Client Dashboard

Purpose: Booking and documentation experience.

Components:

- Total bookings.
- Pending bookings.
- Confirmed events.
- Upcoming event.
- Payment summary.
- Event schedule.
- Latest documentation.

The client dashboard should be simple and easy to understand.

---

# 10. CALENDAR AND SCHEDULING UI

Calendar is a core feature of the application.

Requirements:

- Monthly view.
- Weekly view where practical.
- Daily schedule view.
- Event indicators.
- Event status colors.
- Event detail popover or modal.
- Clear current date indicator.
- Responsive layout.

Rundown presentation should use a timeline layout.

Each rundown item should display:

- Time.
- Activity.
- Description.
- Sequence.

Crew schedules must only display authorized assignments.

---

# 11. FORM DESIGN

All forms must follow a consistent pattern.

Form structure:

1. Page title.
2. Form description.
3. Grouped form sections.
4. Visible labels.
5. Required field indicators.
6. Validation messages.
7. Primary submit action.
8. Secondary cancel action.

Requirements:

- Use appropriate HTML input types.
- Validate required fields.
- Display errors near the relevant fields.
- Preserve user input after validation failure.
- Provide success feedback after submission.
- Prevent duplicate submissions where necessary.

Long forms should use logical sections rather than one crowded layout.

---

# 12. ICONOGRAPHY

Use Lucide icons as the primary icon system.

Recommended icons:

| Purpose | Icon |
|---|---|
| Dashboard | `LayoutDashboard` |
| Events | `CalendarDays` |
| Bookings | `Inbox` |
| Clients | `ContactRound` |
| Services | `BriefcaseBusiness` |
| Crew | `UsersRound` / `Camera` |
| Tasks | `ListChecks` |
| Payments | `Wallet` |
| Documentation | `Images` |
| Reports | `ChartNoAxesCombined` |
| Calendar | `CalendarRange` |
| Client Bookings | `CalendarCheck` / `CalendarPlus` |
| My Assignments | `ClipboardList` |
| Profile / Users | `Users` |
| Settings | `Settings` |
| Notifications | `Bell` |
| Navigation / Actions | `Menu`, `LogOut`, `ArrowLeft`, `ArrowRight`, `ChevronLeft`, `ChevronRight`, `Plus`, `Sparkles`, `X` |

Icon rules:

- Use consistent icon size.
- Use consistent stroke width.
- Avoid mixing unrelated icon libraries.
- Icons must have sufficient contrast.
- Use labels alongside important navigation icons.

Use Lucide's kebab-case names in implementation.

---

# 13. RESPONSIVE DESIGN

The application must work on desktop, tablet, and mobile.

## 13.1 Breakpoints

Follow Tailwind CSS default breakpoints unless there is a clear implementation requirement to customize them.

| Breakpoint | Width |
|---|---|
| Small | 640px |
| Medium | 768px |
| Large | 1024px |
| Extra Large | 1280px |
| 2XL | 1536px |

## 13.2 Desktop

- Persistent sidebar.
- Full dashboard grid.
- Multi-column content.
- Full data tables.
- Spacious content area.

## 13.3 Tablet

- Collapsible sidebar.
- Adaptive dashboard cards.
- Reduced content spacing.
- Responsive tables.

## 13.4 Mobile

- Drawer navigation.
- Single-column content.
- Stacked forms.
- Responsive cards.
- Compact page headers.
- Scrollable tables where necessary.
- Touch-friendly buttons.

All essential functionality must remain available on mobile.

---

# 14. ACCESSIBILITY

Accessibility must be considered throughout the interface.

Requirements:

- Sufficient text contrast.
- Visible keyboard focus.
- Semantic HTML elements.
- Proper input labels.
- Accessible buttons.
- Descriptive alternative text for meaningful images.
- Keyboard-accessible navigation.
- Do not use color as the only status indicator.

Aim for WCAG 2.2 AA contrast standards for normal text and interactive controls.

---

# 15. ANIMATION AND INTERACTION

Animations must be subtle and purposeful.

Allowed interactions:

- Button hover transitions.
- Sidebar transitions.
- Modal fade and scale.
- Dropdown transitions.
- Toast appearance.
- Loading indicators.
- Small interactive feedback.

Recommended duration:

- Fast interactions: 150ms.
- Standard transitions: 200ms.
- Modal transitions: 250ms.

Avoid:

- Excessive bounce effects.
- Long decorative animations.
- Continuous background animations.
- Unnecessary parallax effects.

Respect the user's reduced-motion preferences.

---

# 16. TAILWIND CSS IMPLEMENTATION

Tailwind CSS is the primary styling framework.

Use utility classes and reusable Blade components.

Do not introduce a separate CSS framework.

## 16.1 Theme Configuration

Use centralized design tokens in `resources/css/app.css`:

```css
@import "tailwindcss";

:root {
    color-scheme: dark;
    --color-midnight: #091004;
    --color-bg-elevated: #0e1707;
    --color-lime: #b8ec2c;
    --color-lime-bright: #d7f970;
    --color-lime-soft: #e4fa8d;
    --color-lime-deep: #86b817;
    --color-on-lime: #091004;
    --color-slate: #748469;
    --color-text: #f5f9ed;
    --color-text-secondary: #a6b59b;
    --color-border: #263819;
    --color-border-strong: #395326;
    --color-surface: #121c0a;
    --color-surface-raised: #18250e;
    --color-surface-hover: #213214;
    --color-success: #4ade80;
    --color-warning: #facc15;
    --color-error: #f87171;
    --color-info: #60a5fa;
    --type-display: 'Plus Jakarta Sans', 'DM Sans', ui-sans-serif, system-ui, sans-serif;
    --font-interface: 'Plus Jakarta Sans', 'DM Sans', ui-sans-serif, system-ui, sans-serif;
}

@theme inline {
    --font-sans: var(--font-interface);
    --font-display: var(--type-display);
}
```

## 16.2 Component Reusability

Create reusable Blade components for:

- Buttons.
- Inputs.
- Selects.
- Textareas.
- Cards.
- Modals.
- Tables.
- Badges.
- Alerts.
- Pagination.
- Dashboard statistics.
- Navigation items.

Avoid duplicating large blocks of styling across Blade templates.

## 16.3 Styling Rules

1. Prefer Tailwind utility classes.
2. Reuse design tokens.
3. Avoid arbitrary hexadecimal colors in component markup.
4. Avoid excessive custom CSS.
5. Do not use inline styles unless necessary.
6. Keep component classes readable.
7. Maintain responsive behavior.
8. Keep visual consistency across all roles.

---

# 17. DESIGN CONSISTENCY RULES

The following rules are mandatory.

1. All application pages must follow the **Deep Olive & Electric Lime** identity.
2. Sidebar must use Elevated Olive (`#0E1707`) with Electric Lime active pill (`#B8EC2C` → `#DDF976`).
3. Electric Lime (`#B8EC2C` / `#D7F970`) is used for primary pill buttons, hero/CTA surfaces, and primary highlights.
4. Obsidian Olive (`#091004`) is the primary dark foundation and text color on lime surfaces.
5. `Plus Jakarta Sans` (with `DM Sans` fallback) is the unified display and interface font.
6. Components must use consistent border radius (`999px` pills/icons, `14px` inputs, `20px` cards, `24–32px` modals/heroes).
7. Buttons must share consistent pill shapes, sizes, and states.
8. Form fields must share consistent styling.
9. Data tables must follow the same visual structure.
10. Status badges must use consistent semantic colors.
11. Responsive behavior is mandatory.
12. All role dashboards must use the same visual language.
13. Avoid generic default admin templates.
14. Avoid mixing light and dark themes inconsistently outside the intentional two-tone lime/olive contrast.
15. Accessibility must not be sacrificed for aesthetics.

---

# 18. AI AGENT IMPLEMENTATION INSTRUCTIONS

The AI Agent must treat this document as the authoritative visual design specification.

Before implementing a page:

1. Review this `StyleGuide.md`.
2. Identify existing reusable components.
3. Reuse the established color tokens.
4. Follow typography rules.
5. Follow layout and spacing rules.
6. Follow responsive requirements.
7. Apply consistent interaction states.
8. Verify visual consistency with existing pages.

The agent must not:

- Introduce unrelated color palettes.
- Randomly change the brand identity.
- Use a different font system.
- Create inconsistent sidebar styles.
- Introduce another CSS framework.
- Use excessive decorative effects.
- Replace reusable components with duplicated markup.
- Ignore mobile responsiveness.

When a new component is required, it must follow the existing design system.

If a design decision is not explicitly specified, choose the simplest option that is consistent with the established visual identity.

Any major design-system modification must be documented and approved before implementation.

---

# 19. FINAL DESIGN DEFINITION

The Event Management & Scheduling System uses a **Deep Olive & Electric Lime** design system inspired by `referensi ui.jpg`.

The visual identity is built around:

- Obsidian Olive (`#091004`) and Elevated Olive (`#0E1707`) dark foundations.
- Electric Lime (`#B8EC2C`) and Bright Lime (`#D7F970`) primary accents and two-tone feature cards.
- Dark Olive surfaces (`#121C0A`, `#18250E`) with subtle borders (`#263819`).
- Olive Slate (`#748469`) supporting information.
- `Plus Jakarta Sans` + `DM Sans` geometric sans-serif typography with tabular numbers.
- Generous rounded cards and pill-shaped interactive controls.
- Consistent responsive layouts across all roles.

The final experience must feel modern, bold, high-contrast, and operationally efficient.

**End of StyleGuide.md**
