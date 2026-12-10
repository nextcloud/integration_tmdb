# The Movie Database integration in Nextcloud

This app adds a search provider for movies, persons and TV series as well as a reference provider.

## 🔧 Configuration

### Admin settings

There is a "Connected accounts" **admin** settings section to manage your API keys.

## Audit log

When the `admin_audit` app is enabled, these actions are written to the audit log. API keys are never logged, only the names of the changed settings.

| Operation | Logged when |
|---|---|
| `integration_tmdb.admin_api_key.updated` | An admin sets, changes or removes the instance-wide TMDB API keys |
| `integration_tmdb.user_api_key.updated` | A user sets, changes or removes their own TMDB API keys |

## 🛠️ State of maintenance

While there are some things that could be done to further improve this app, the app is currently maintained with **limited effort**. This means:

* The main functionality works for the majority of the use cases
* We will ensure that the app will continue to work like this for future releases and we will fix bugs that we classify as 'critical'
* We will not invest further development resources ourselves in advancing the app with new features
* We do review and enthusiastically welcome community PR's

We would be more than excited if you would like to collaborate with us. We will merge pull requests for new features and fixes. We also would love to welcome co-maintainers.

If you are a customer of Nextcloud and you have a strong business case for any development of this app, we will consider your wishes for our roadmap. Please contact your account manager to talk about the possibilities.
