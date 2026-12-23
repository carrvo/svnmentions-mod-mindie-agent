# svnmentions-mod-mindie-agent

An [authentication](https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Headers/WWW-Authenticate) module for [SVNmentions](https://github.com/carrvo/SVNmentions) and [SVNmentions-hook](https://github.com/carrvo/SVNmentions-hook) to provide the [Bearer](https://developer.mozilla.org/en-US/docs/Web/HTTP/Guides/Authentication#bearer) scheme through [MIndie-Agent](https://github.com/carrvo/mindie-agent).

## Setup

Repositories that use this must be set up with
```
[default]
SELFAUTH_SQLITE_PATH = /var/lib/mindie-agent/multiuser.sqlite3
MINTOKEN_CURL_TIMEOUT = 4
MIndieAgentPath = /mindie-agent/idp
MIndieAgentAgent = SVNmention+MIndie-Agent (https://github.com/carrvo/svnmentions-mod-mindie-agent) curl/8.5.0
HTTP_HOST = demo.local
HTTPS = FALSE
```

Note that you must have `MIndieAgentPath` be a valid MIndie-Agent endpoint on your system, using the same `SELFAUTH_SQLITE_PATH`.

### Known Issues

#### Subversion Environments

Testing has not yielded success with the `[default]` heading. However, use of the desired hook-specific heading will succeed (such as `[post-commit]`).

## License

Copyright 2024 by carrvo

I have not decided on which license to declare as of yet.

