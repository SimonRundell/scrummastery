# Scrum Mastery - FeastFast Edition

Scrum Mastery is a React + Vite simulation game where you act as a Scrum Manager delivering a food ordering MVP in a fixed number of sprints.

## Features
- Backlog grooming and sprint planning with team capacity
- Daily standups, blockers, and sprint execution
- Sprint review feedback and retrospective actions
- Score and velocity tracking across sprints

## Tech Stack
- React 18
- Vite 5
- PHP proxy for AI calls

## Getting Started

### Prerequisites
- Node.js 18+ recommended
- PHP 8+ (for the proxy, if you are running the AI integration)

### Install
```bash
npm install
```

### Run Dev Server
```bash
npm run dev
```

### Build
```bash
npm run build
```

### Preview Production Build
```bash
npm run preview
```

## AI Proxy Setup (Optional)
The app can call an AI proxy to generate standups and feedback.

- The proxy is in `api/proxy.php`.
- The frontend calls `API_URL` in `src/App.jsx`. Update it to your server domain.
- The proxy reads the API key from `../../claude-key.txt`. Move this file outside the web root for safety.

You need to register for a Claude API Key to use Claude in the analysis and feedback.

Example local setup:
1. Place your key in a file outside the web root.
2. Update `proxy.php` to read the correct file path.
3. Adjust `$allowed_origin` to match your Vite dev server URL.

## Security Notes
- Do not commit API keys or `claude-key.txt`.
- Restrict CORS to trusted origins only.
- Keep the proxy behind HTTPS when deployed.

## Project Structure
- `src/App.jsx` - main UI and simulation logic
- `src/main.jsx` - app entry point
- `src/App.css` - global styles
- `api/proxy.php` - AI proxy endpoint

## License
This project is licensed under Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International (CC BY-NC-SA 4.0).

You are free to share and adapt the material for non-commercial purposes, as long as you provide attribution and distribute contributions under the same license.

See [LICENSE.txt](LICENSE.txt).

## Author
Created by Simon Rundell (simonrundell@exe-coll.ac.uk), Programme Leader, Exeter College, Exeter, Devon
