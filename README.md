# Ender Security (authorization foundation)

Supports the Identity contract, runtime permission providers, explicit voters and fail-closed authorization.
An optional app/Doctrine integration may load permissions and roles from a database.
This is **not** an authentication, session, CSRF, password or complete security subsystem.
All authorization decisions must be enforced on the server, not just in templates.
