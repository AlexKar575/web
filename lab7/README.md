# Лабораторная работа №7: Объектно-ориентированное программирование

## Описание классов

### 1. Класс `User` (`App\Classes\User`)
Базовый класс, описывающий пользователя системы.

- **Свойства**:
  - `public string $name` — имя пользователя;
  - `public string $login` — логин пользователя;
  - `private string $password` — пароль пользователя (инкапсулирован, доступен только внутри класса).
- **Методы**:
  - `__construct(string $name, string $login, string $password)` — конструктор класса с использованием механизма продвижения параметров до свойств (Constructor Property Promotion);
  - `showInfo(): void` — выводит имя и логин пользователя;
  - `__destruct()` — деструктор, выводит сообщение об удалении пользователя при освобождении объекта из памяти.

### 2. Класс `SuperUser` (`App\Classes\SuperUser`)
Дочерний класс, расширяющий базовый класс `User`.

- **Свойства**:
  - `public string $role` — роль суперпользователя в системе.
- **Методы**:
  - `__construct(string $name, string $login, string $password, string $role)` — конструктор, вызывает конструктор родителя `parent::__construct(...)` и устанавливает значение роли;
  - `showInfo(): void` — перегруженный метод, выводящий имя, логин и роль суперпользователя.

---

## Диаграмма классов (PlantUML)

```plantuml
@startuml
skinparam classAttributeIconSize 0

namespace App.Classes {
    class User {
        + name: string
        + login: string
        - password: string
        + __construct(name: string, login: string, password: string)
        + showInfo(): void
        + __destruct(): void
    }

    class SuperUser {
        + role: string
        + __construct(name: string, login: string, password: string, role: string)
        + showInfo(): void
    }

    User <|-- SuperUser
}
@enduml
```

### Ссылка на диаграмму (PlantUML Server PNG)
![PlantUML Class Diagram](http://www.plantuml.com/plantuml/png/SoWkIImgAStDuKhEIImkLWZ8pydCpn9pyn9BL83GjLFo2p8BSp8BKyhEpy-bL2e0yI5j1a1o3L6yYnFpYhEAKwfeGcn60000)

