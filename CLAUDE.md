# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

A single-page 3D interactive product concept viewer for a holographic cube display. Built for XAMPP local testing.

## Running the Project

Access via XAMPP Apache at: `http://localhost/holo_cube/index.php`

## Architecture

**Single-file application** (`index.php`) containing:
- PHP header comments (no server-side logic used)
- Embedded CSS with 3D transforms and responsive design
- Vanilla JavaScript for mouse/touch interaction

**Key interaction mechanics:**
- `mousemove` / `touchmove` events calculate rotation angles based on cursor position
- CSS `transform: rotateX/rotateY` applied to `.product-card` element
- Dynamic `radial-gradient` updates on `.glare-layer` for light reflection effect
- Shadow direction shifts with cursor movement for enhanced depth

**Configuration constants** (in `<script>` section):
- `MAX_ROTATE`: Maximum tilt angle in degrees (default: 14)
- `SCALE`: Hover scale factor (default: 1.03)

## File Structure

```
holo_cube/
├── index.php              # Main application
└── assets/images/
    └── product.png        # Product concept image (16:9 aspect ratio expected)
```
