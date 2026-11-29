#!/usr/bin/env python3
"""
Single Source of Truth loader for Brno venues from config/venues.yaml.
Provides:
  - Specificity-sorted venue definitions for deterministic Python parsers
  - Dynamic Gemini prompt context for AI batch & Instagram vision extractors
"""

import os
import unicodedata
from typing import Any, Dict, List, Optional

try:
    import yaml
except ImportError:
    yaml = None

_CACHED_VENUES: Optional[List[Dict[str, Any]]] = None


def _strip_diacritics(text: str) -> str:
    nfkd = unicodedata.normalize("NFKD", text)
    return "".join(ch for ch in nfkd if not unicodedata.combining(ch)).lower()


def _venues_yaml_path() -> str:
    scrapers_dir = os.path.dirname(os.path.abspath(__file__))
    project_root = os.path.dirname(scrapers_dir)
    return os.path.join(project_root, "config", "venues.yaml")


def load_venues(force_reload: bool = False) -> List[Dict[str, Any]]:
    """Loads venues from config/venues.yaml sorted by specificity descending."""
    global _CACHED_VENUES
    if _CACHED_VENUES is not None and not force_reload:
        return _CACHED_VENUES

    path = _venues_yaml_path()
    if yaml is None or not os.path.exists(path):
        _CACHED_VENUES = []
        return _CACHED_VENUES

    with open(path, "r", encoding="utf-8") as f:
        data = yaml.safe_load(f) or {}

    venues = data.get("venues") or []
    venues.sort(key=lambda v: (-int(v.get("specificity", 2)), v.get("slug", "")))
    _CACHED_VENUES = venues
    return _CACHED_VENUES


def get_known_venues_for_matcher() -> List[Dict[str, Any]]:
    """Returns specificity-sorted venue entries with both diacritic and ASCII keywords."""
    result: List[Dict[str, Any]] = []
    for v in load_venues():
        raw_aliases = list(v.get("aliases") or [])
        if v.get("name"):
            raw_aliases.append(v["name"])

        keywords: List[str] = []
        seen = set()
        for a in raw_aliases:
            for variant in (a.lower().strip(), _strip_diacritics(a).strip()):
                if variant and len(variant) >= 3 and variant not in seen:
                    seen.add(variant)
                    keywords.append(variant)

        # Sort longer keywords first within the same venue
        keywords.sort(key=len, reverse=True)

        addr = v.get("address") or ""
        city = v.get("city") or "Brno"
        full_address = f"{addr}, {city}" if addr and city.lower() not in addr.lower() else (addr or city)

        result.append({
            "slug": v.get("slug"),
            "name": v.get("name"),
            "address": full_address,
            "city": city,
            "specificity": int(v.get("specificity", 2)),
            "keywords": keywords,
        })
    return result


def build_gemini_venue_context() -> str:
    """Builds the dynamic campus & venue mapping block for Gemini system prompts."""
    lines: List[str] = []
    for v in load_venues():
        hint = v.get("prompt_hint")
        slug = v.get("slug")
        if hint and slug:
            lines.append(f"     * {hint}. venue_slug_hint: '{slug}'")
    return "\n".join(lines)


def get_valid_slugs() -> List[str]:
    """Returns all canonical venue slugs from config/venues.yaml."""
    return [v["slug"] for v in load_venues() if v.get("slug")]
