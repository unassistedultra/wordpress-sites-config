# WordPress Sites Configuration

This repository contains shared configurations, custom themes, and plugins for the WordPress multi-site network.

## Sites Managed

1. **hunting.diy** - Hunting and outdoor activities
2. **huntshadow.com** - Advanced hunting techniques  
3. **jeremycriddle.com** - Personal portfolio
4. **reedaid.com** - Emergency preparedness
5. **skywatchmesh.com** - UAP intelligence hub
6. **turkeyandelk.com** - Turkey and elk hunting

## Repository Structure

```
├── mu-plugins/           # Must-use plugins (auto-activated)
│   └── uap-intelligence-filter.php
├── themes/               # Custom themes and modifications
├── custom-configs/       # Site-specific configurations
└── security/            # Security configurations and rules
```

## Must-Use Plugins

### UAP Intelligence Filter
- **Purpose**: Filters RSS feeds for quality UAP content
- **Location**: All sites with RSS aggregation
- **Status**: Active across network

## Security Features

- ✅ XML-RPC disabled network-wide
- ✅ Login attempt monitoring
- ✅ IP-based blocking for persistent threats  
- ✅ Automated security logging

## Backup Integration

All configurations are included in the automated backup system:
- Daily backups at 2:00 AM
- Full database and file backups
- Compressed archives with rotation

## Development Workflow

1. Make changes in local repository
2. Test on staging environment  
3. Commit and push to GitHub
4. Deploy to production sites via automated sync

## Deployment

Custom deployment scripts sync configurations across all 6 sites while preserving site-specific settings.

---

**Repository:** `unassistedultra/wordpress-sites-config`  
**Network:** 6 WordPress sites on VPS  
**Author:** Jeremy Criddle (@unassistedultra)