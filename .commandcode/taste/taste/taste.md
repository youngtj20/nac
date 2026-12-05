# Taste
- Prefers standard, readable font sizes over micro-typography — pushes back on tiny text (sub-10px labels, badges, captions, nav/menu items) and wants it sized to look professional. Confidence: 0.9
- Treats ~16px as the floor for reading copy and navigation text; sub-16px is only acceptable for metadata/labels where space forces it. Confidence: 0.75
- Expects layout/spacing fixes to hold across varying content volumes (e.g. 4, 5, 6 nav items), not just the exact configuration that was tested — a fix that degrades or caps out at 5–6 items counts as incomplete. Confidence: 0.7
- Expects a fully functional CMS: every public-facing string and image should be editable from the admin, and hard-coded copy/images in views count as a defect to be wired into the CMS rather than left in place. Confidence: 0.9
- Expects site navigation (header menu, dropdown submenus, footer link columns) to be managed from the admin too — hard-coded menus in Blade templates are treated as missing CMS functionality, not as an acceptable default. Confidence: 0.85
- Expects presentation/layout tweaks (menu item spacing, nav sizing and similar visual tuning) to be exposed as admin settings rather than baked into code. Confidence: 0.65
