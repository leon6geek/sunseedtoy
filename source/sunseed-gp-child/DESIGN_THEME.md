# Design theme

**Status: placeholder.** Current colors / radii / shadows in `assets/css/tokens.css` are carried over from the first static draft, which Ricky did not like. A separate design exploration is producing several homepage directions; when Ricky picks one, only `tokens.css` (and, if needed, `chrome.css` / `components.css`) change. Templates and data stay as they are.

Rules:
- Every color, radius, shadow and font family is a custom property in `tokens.css`; no hex values elsewhere.
- Font: Nunito variable, self-hosted (`assets/fonts/`), preloaded. Replace the file and `@font-face` if the chosen design uses another face.
- Load order: tokens → base → chrome → components → pages. GeneratePress's own stylesheet is dequeued on our templates.
- Images: WordPress sizes plus `card` (520px). Always output width/height.
