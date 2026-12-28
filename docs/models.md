# Laravel Models Documentation

Generated on: 2025-07-15 02:41:49

## Activity

**Table:** `activities`

**Primary Key:** `id`

### Database Columns
| Column | Type | Nullable | Default | Attributes | Description |
|--------|------|----------|---------|------------|-------------|
| `id` | bigint | NO | NULL | AUTO_INCREMENT, UNSIGNED | [Description] |
| `lecturer_id` | string | NO | NULL |  | [Description] |
| `lecturer_name` | string | NO | NULL |  | [Description] |
| `title` | string | NO | NULL |  | [Description] |
| `date` | date | NO | NULL |  | [Description] |
| `start_time` | string | NO | NULL |  | [Description] |
| `end_time` | string | NO | NULL |  | [Description] |
| `location` | string | NO | NULL |  | [Description] |
| `participants` | string | NO | NULL |  | [Description] |
| `organized_by` | string | NO | NULL |  | [Description] |
| `description` | text | YES | NULL |  | [Description] |
| `created_by_user_id` | bigint | YES | NULL | UNSIGNED | [Description] |
| `created_at` | datetime | YES | NULL |  | [Description] |
| `updated_at` | datetime | YES | NULL |  | [Description] |

### Indexes & Constraints
- **INDEX** (`created_by_user_id`)
- **PRIMARY KEY** (`id`)

### Eloquent Relationships

### Model Properties
**Fillable Attributes:**
- `lecturer_id`
- `lecturer_name`
- `title`
- `date`
- `start_time`
- `end_time`
- `location`
- `participants`
- `organized_by`
- `description`

**Attribute Casts:**
- `id` => `int`


---

## Feedback

**Table:** `feedback`

**Primary Key:** `id`

### Database Columns
| Column | Type | Nullable | Default | Attributes | Description |
|--------|------|----------|---------|------------|-------------|
| `id` | bigint | NO | NULL | AUTO_INCREMENT, UNSIGNED | [Description] |
| `user_id` | bigint | NO | NULL | UNSIGNED | [Description] |
| `role` | string | NO | NULL |  | [Description] |
| `subject` | string | NO | NULL |  | [Description] |
| `message` | text | NO | NULL |  | [Description] |
| `created_at` | datetime | YES | NULL |  | [Description] |
| `updated_at` | datetime | YES | NULL |  | [Description] |

### Indexes & Constraints
- **INDEX** (`user_id`)
- **PRIMARY KEY** (`id`)

### Eloquent Relationships

### Model Properties
**Fillable Attributes:**
- `user_id`
- `role`
- `subject`
- `message`

**Attribute Casts:**
- `id` => `int`


---

