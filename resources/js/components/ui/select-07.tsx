import * as React from "react";
import {
  Select,
  SelectContent,
  SelectGroup,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";

export interface Select07Option {
  value: string;
  label: string;
  disabled?: boolean;
}

interface Select07Props {
  options?: Select07Option[];
  defaultValue?: string;
  value?: string;
  onValueChange?: (value: string) => void;
  placeholder?: string;
  className?: string;
}

const DEFAULT_OPTIONS: Select07Option[] = [
  { value: "free", label: "Free" },
  { value: "pro", label: "Pro" },
  { value: "enterprise", label: "Enterprise", disabled: true },
  { value: "custom", label: "Custom (contact sales)", disabled: true },
];

export function Select07({
  options = DEFAULT_OPTIONS,
  defaultValue = "pro",
  value,
  onValueChange,
  placeholder = "Select a plan",
  className = "w-full max-w-56",
}: Select07Props) {
  return (
    <Select defaultValue={defaultValue} value={value} onValueChange={onValueChange}>
      <SelectTrigger className={className}>
        <SelectValue placeholder={placeholder} />
      </SelectTrigger>
      <SelectContent>
        <SelectGroup>
          {options.map((opt) => (
            <SelectItem key={opt.value} value={opt.value} disabled={opt.disabled}>
              {opt.label}
            </SelectItem>
          ))}
        </SelectGroup>
      </SelectContent>
    </Select>
  );
}

export default Select07;
