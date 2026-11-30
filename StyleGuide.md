# STYLE GUIDE
# Event Management & Scheduling System

**Design System:** Dark Teal Modern  
**Document Version:** 1.0  
**Status:** Approved Design Direction  
**Last Updated:** November 2026  
**Frontend:** Blade + Tailwind CSS + Alpine.js

---

# 1. DESIGN PHILOSOPHY

## 1.1 Design Direction

The application uses a Dark Teal Modern visual identity inspired by the supplied color palette and UI component references.

The design combines a dark, sophisticated interface with elegant typography, subtle surfaces, rounded components, and carefully controlled accent colors.

The interface should communicate:

- Professionalism.
- Elegance.
- Modernity.
- Reliability.
- Simplicity.
- Operational efficiency.

The application must look like a professional event management platform, not a generic admin dashboard or a wedding invitation website.

## 1.2 Core Design Principles

### A. Dark Teal Identity

Deep teal is the primary visual identity of the application.

Use deep teal for:
- Sidebar.
- Primary navigation.
- Primary buttons.
- Active navigation states.
- Important interactive elements.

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

The following colors are derived from the supplied primary palette reference.

| Token | Hex | Purpose |
|---|---|---|
| Midnight | #0A0F14 | Deep background |
| Deep Teal | #0F3D3E | Primary brand and sidebar |
| Muted Teal | #2E6F73 | Secondary brand and interactive surfaces |
| Slate | #7F8A9B | Muted information |
| Warm Beige | #EADCC8 | Warm accent and decorative surfaces |
| Burnt Orange | #C6601F | Limited accent highlight |

These color values must be centralized and reused throughout the application.

## 2.2 Neutral Palette

Additional neutral colors are required for readability and surface separation.

| Token | Hex | Purpose |
|---|---|---|
| Text Primary | #FAF9F4 | Main text |
| Text Secondary | #C4C8C5 | Secondary text |
| Text Muted | #7F8A9B | Supporting text |
| Border | #26383A | Component borders |
| Surface | #111B20 | Main card surface |
| Surface Elevated | #17272B | Elevated card surface |
| Surface Interactive | #1D3437 | Hover and active surfaces |
| White | #FFFFFF | High-contrast text and selected light content |

## 2.3 Color Usage Rules

### Midnight — #0A0F14

Used for:
- Main application background.
- Dark sections.
- Dark overlay.
- Modal backdrop.

### Deep Teal — #0F3D3E

Used for:
- Main sidebar.
- Primary navigation identity.
- Primary buttons.
- Active menu indicators.
- Important interactive elements.

### Muted Teal — #2E6F73

Used for:
- Secondary buttons.
- Active tabs.
- Interactive cards.
- Secondary emphasis.
- Selected navigation states.

### Slate — #7F8A9B

Used for:
- Muted labels.
- Metadata.
- Placeholder text.
- Disabled information.
- Supporting descriptions.

### Warm Beige — #EADCC8

Used for:
- Decorative highlights.
- Special content surfaces.
- Selected warm visual elements.
- Subtle branding accents.

Do not use warm beige as the default text color on a light background.

### Burnt Orange — #C6601F

Used selectively for:
- Special highlights.
- Important announcements.
- Featured content.
- Small visual indicators.
- Limited promotional elements.

Burnt Orange must not become the dominant application color.

Do not use orange for every primary button, navigation item, or card.

## 2.4 Color Distribution

Recommended approximate visual distribution:

- 55% Midnight and dark surfaces.
- 25% Deep Teal and Muted Teal.
- 15% neutral text and supporting surfaces.
- 5% Warm Beige and Burnt Orange accents.

These percentages are visual guidelines, not strict CSS constraints.

## 2.5 Semantic Colors

Operational status colors must remain distinguishable from brand colors.

| Status | Color | Hex |
|---|---|---|
| Success | Green | #22C55E |
| Warning | Amber | #F59E0B |
| Error | Red | #EF4444 |
| Information | Blue | #3B82F6 |
| Pending | Amber | #F59E0B |
| Confirmed | Teal | #2E6F73 |
| In Progress | Indigo | #6366F1 |
| Completed | Green | #22C55E |
| Rejected | Red | #EF4444 |
| Cancelled | Gray | #64748B |

Status badges must have both readable text and a distinguishing color.

Never communicate status using color alone.

---

# 3. TYPOGRAPHY SYSTEM

## 3.1 Font Families

The application uses two primary font families.

### Display Font: Playfair Display

Purpose:
- Main page headings.
- Hero headings.
- Event names.
- Featured content titles.
- Special editorial elements.

Character:
- Elegant.
- Sophisticated.
- Editorial.
- Premium.

### Interface Font: DM Sans

Purpose:
- Body text.
- Navigation.
- Buttons.
- Forms.
- Data tables.
- Dashboard statistics.
- Labels.
- Supporting information.

Character:
- Modern.
- Clean.
- Readable.
- Professional.

## 3.2 Typography Hierarchy

| Element | Font | Size | Weight |
|---|---|---|---|
| Hero Heading | Playfair Display | 48–64px | Regular |
| Page Heading | Playfair Display | 28–36px | Regular |
| Section Heading | DM Sans | 20–24px | Semibold |
| Card Heading | DM Sans | 16–18px | Semibold |
| Body | DM Sans | 14–16px | Regular |
| Supporting Text | DM Sans | 12–14px | Regular |
| Navigation | DM Sans | 14px | Medium |
| Button | DM Sans | 14px | Semibold |
| Metadata | DM Sans | 12px | Regular |

Typography sizes may adapt responsively.

## 3.3 Typography Rules

1. Use Playfair Display selectively.
2. Use DM Sans for operational information.
3. Avoid using multiple font families beyond the defined system.
4. Maintain readable line heights.
5. Avoid excessive letter spacing in body text.
6. Use uppercase typography only for small labels or metadata when appropriate.
7. Avoid oversized headings inside operational dashboard cards.

## 3.4 Font Implementation

Use locally hosted or properly loaded Google Fonts.

Recommended font configuration:

- Playfair Display: weights 400 and 500.
- DM Sans: weights 400, 500, 600, and 700.

Provide sensible fallback fonts.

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

#0F3D3E

Specifications:

- Fixed or sticky positioning on desktop.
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

The application uses rounded components inspired by the supplied UI reference.

| Component | Radius |
|---|---|
| Small button | 8px |
| Input field | 10px |
| Standard card | 14px |
| Large card | 18px |
| Modal | 18px |
| Badge | Full rounded |
| Avatar | Full rounded |

Avoid excessive pill-shaped elements for ordinary dashboard components.

Pill-shaped buttons may be used selectively for special actions or compact controls.

---

# 7. SHADOWS AND DEPTH

Use subtle shadows to establish visual hierarchy.

Recommended approach:

- Small shadow for dropdowns.
- Medium shadow for modal and floating elements.
- Minimal shadow for standard cards.
- Border-based separation for ordinary dashboard sections.

Avoid:
- Heavy black shadows.
- Excessive glow effects.
- Strong neumorphism.
- Excessive backdrop blur.
- Decorative shadows on every component.

The overall interface should remain clean and controlled.

---

# 8. COMPONENT DESIGN SYSTEM

All components must be reusable and consistent.

## 8.1 Buttons

### Primary Button

- Background: Deep Teal.
- Text: #FAF9F4.
- Radius: 8px.
- Font: DM Sans Semibold.
- Hover: Slightly lighter teal.
- Focus: Visible focus ring.

### Secondary Button

- Background: Surface Elevated.
- Text: Text Primary.
- Border: Border.
- Hover: Surface Interactive.

### Accent Button

- Background: Burnt Orange.
- Text: White.
- Use only for specific highlighted actions.

### Danger Button

- Background: Red.
- Text: White.

Button sizes:

- Small: 32px height.
- Medium: 40px height.
- Large: 48px height.

All buttons must include:
- Hover state.
- Focus state.
- Disabled state.
- Loading state when applicable.

## 8.2 Input Fields

Input fields use:

- Dark surface background.
- Subtle border.
- Light text.
- Muted placeholder.
- Deep teal focus indicator.
- Consistent padding.
- Rounded corners.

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

- Use dark elevated surfaces.
- Have clear selected states.
- Support keyboard interaction.
- Provide sufficient contrast.
- Avoid clipping outside the viewport.

## 8.4 Cards

Cards use:

- Surface: #111B20.
- Border: #26383A.
- Radius: 14–18px.
- Padding: 20–24px.
- Subtle shadow where necessary.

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
| Dashboard | LayoutDashboard |
| Events | CalendarDays |
| Bookings | ClipboardList |
| Clients | Users |
| Services | BriefcaseBusiness |
| Crew | Camera |
| Tasks | ListChecks |
| Payments | Wallet |
| Documentation | Images |
| Reports | ChartNoAxesCombined |
| Settings | Settings |
| Notifications | Bell |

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

Use centralized design tokens.

For Tailwind CSS v4, configure the theme in the main CSS file using @theme.

Example:

```css
@import "tailwindcss";

@theme {
    /* Brand Colors */
    --color-brand-midnight: #0A0F14;
    --color-brand-primary: #0F3D3E;
    --color-brand-secondary: #2E6F73;
    --color-brand-muted: #7F8A9B;
    --color-brand-beige: #EADCC8;
    --color-brand-accent: #C6601F;

    /* Neutral Colors */
    --color-background: #0A0F14;
    --color-surface: #111B20;
    --color-surface-elevated: #17272B;
    --color-surface-interactive: #1D3437;
    --color-border: #26383A;

    --color-text-primary: #FAF9F4;
    --color-text-secondary: #C4C8C5;
    --color-text-muted: #7F8A9B;

    /* Semantic Colors */
    --color-success: #22C55E;
    --color-warning: #F59E0B;
    --color-danger: #EF4444;
    --color-info: #3B82F6;

    /* Typography */
    --font-display: "Playfair Display", serif;
    --font-sans: "DM Sans", sans-serif;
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

1. All application pages must follow the Dark Teal Modern identity.
2. Sidebar must use Deep Teal (#0F3D3E).
3. Burnt Orange (#C6601F) must only be used for limited highlights.
4. Midnight (#0A0F14) is the primary dark foundation.
5. Playfair Display is reserved for selected display headings.
6. DM Sans is the primary interface font.
7. Components must use consistent border radius.
8. Buttons must share consistent sizes and states.
9. Form fields must share consistent styling.
10. Data tables must follow the same visual structure.
11. Status badges must use consistent semantic colors.
12. Responsive behavior is mandatory.
13. All role dashboards must use the same visual language.
14. Avoid generic default admin templates.
15. Avoid excessive gradients and decorative effects.
16. Avoid excessive glassmorphism and neumorphism.
17. Avoid mixing light and dark themes inconsistently.
18. Accessibility must not be sacrificed for aesthetics.

---

# 18. AI AGENT IMPLEMENTATION INSTRUCTIONS

The AI Agent must treat this document as the authoritative visual design specification.

Before implementing a page:

1. Review this STYLE_GUIDE.md.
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

The Event Management & Scheduling System uses a Dark Teal Modern design system inspired by the supplied palette and component references.

The visual identity is built around:

- Midnight dark foundation.
- Deep Teal primary identity.
- Muted Teal secondary elements.
- Slate supporting information.
- Warm Beige decorative highlights.
- Limited Burnt Orange accents.
- Playfair Display display typography.
- DM Sans interface typography.
- Rounded and structured components.
- Subtle depth and controlled shadows.
- Consistent responsive layouts.

The final experience must feel elegant, modern, professional, and operationally efficient.

**End of STYLE_GUIDE.md**
