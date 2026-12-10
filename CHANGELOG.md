# Changelog

## [Unreleased]
- [ENHANCEMENT] Expose the `inheritable` and `inherited` flags on GraphQL property types [#40](https://github.com/open-dxp/data-hub-bundle/pull/40)

## 1.1.3
- [BUGFIX] GraphQL types load again with `webonyx/graphql-php` 15.52.1, which made the private members of its types protected

## 1.1.2
- [BUGFIX] A GraphQL mutation that changes the tags of an element dispatches the tag events. OpenDXP dispatches them from 1.6 on

## 1.1.1
- [BUGFIX] GraphQL endpoints build their schema again when a class has a Block field [#32](https://github.com/open-dxp/data-hub-bundle/pull/32)
- [CHORE] Check dependencies, code and commits for security issues

## 1.1.0
- [CHORE] Replace Codeception with Pest and `open-dxp/test-foundation`
- [CHORE] Require `open-dxp/opendxp` ^1.5

## 1.0.8
- [BUGFIX] Add _object_folder to relation and object property unions [#24](https://github.com/open-dxp/data-hub-bundle/pull/24)

## 1.0.7
- [BUGFIX] Make getDocument folder-safe (resolve document folders) [#22](https://github.com/open-dxp/data-hub-bundle/pull/22)
- [BUGFIX] Register _object_folder in relation/object union getTypes() [#23](https://github.com/open-dxp/data-hub-bundle/pull/23)

## 1.0.6
- [BUGFIX] Fix undefined array key when a document image editable references a missing asset [#20](https://github.com/open-dxp/data-hub-bundle/pull/20)
- [ENHANCEMENT] Improve RenderletType relation resolution and type field [#21](https://github.com/open-dxp/data-hub-bundle/pull/21)

## 1.0.5
- [BUGFIX] Fix undefined array key in document editables sort index for nested blocks [#19](https://github.com/open-dxp/data-hub-bundle/pull/19)
- [BUGFIX] Fix misleading and misspelled property/metadata key descriptions [#18](https://github.com/open-dxp/data-hub-bundle/pull/18)
- [BUGFIX] DocumentFolderType: use key instead of filename field [#17](https://github.com/open-dxp/data-hub-bundle/pull/17)

## 1.0.4
- [BUGFIX] Fix relations/properties pointing to document folders [#16](https://github.com/open-dxp/data-hub-bundle/pull/16)

## 1.0.3
- [BUGFIX] Fix relations to object folder [#14](https://github.com/open-dxp/data-hub-bundle/pull/14)
- [ENHANCEMENT] Add php 8.5 support [#15](https://github.com/open-dxp/data-hub-bundle/pull/15)

## 1.0.2
- [CHORE] Update branding names [#11](https://github.com/open-dxp/data-hub-bundle/pull/11)
- [CHORE] Remove outdated references to GitHub issues and comments. [#12](https://github.com/open-dxp/data-hub-bundle/pull/12)
- [BUGFIX] AreablockDataType: Remove _editableType and _editableName fields [#8](https://github.com/open-dxp/data-hub-bundle/pull/8)
- [BUGFIX] DocumentFolderType: Missing type and properties fields [#7](https://github.com/open-dxp/data-hub-bundle/pull/7)
- [BUGFIX] Add missing Asset\Image focalPoints [#10](https://github.com/open-dxp/data-hub-bundle/pull/10)
- [BUGFIX] Add missing DocumentElementType Renderlet [#9](https://github.com/open-dxp/data-hub-bundle/pull/9)

## 1.0.1
- [CHORE] Adjust Test Setup [#4](https://github.com/open-dxp/data-hub-bundle/pull/4)
- [CHORE] Apply changes from upstream version 1.9.5 [#6](https://github.com/open-dxp/data-hub-bundle/pull/6)

## 1.0.0
- [NEW FEATURE] Initial release
- [CHORE] Fix tests [#1](https://github.com/open-dxp/data-hub-bundle/pull/1)
- [CHORE] Fix tests [#2](https://github.com/open-dxp/data-hub-bundle/pull/2)
- [CHORE] Update references & docs [#3](https://github.com/open-dxp/data-hub-bundle/pull/3)
