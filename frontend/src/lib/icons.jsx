import {
  Zap, Bolt, Sun, SunMedium, Server, UtilityPole, Cable, Plug, PlugZap, Power, Battery, BatteryCharging,
  Lightbulb, CircuitBoard, Cpu, Gauge, Activity, Settings, Cog, Wrench, Hammer, HardHat, Construction, Ruler,
  PenTool, ClipboardList, FileCheck, Truck, Container, Factory, Warehouse, Building, Building2, House, Landmark,
  Database, Network, LayoutGrid, Layers, ShieldCheck, Shield, BadgeCheck, CircleCheck, Award, Medal, Star, Clock,
  Timer, Calendar, Users, Handshake, Headset, Pointer, Target, TrendingUp, Rocket, Leaf, Wind, Recycle, Droplets,
  Flame, Thermometer, Globe, MapPin, Phone, Mail, Briefcase, Radio,
} from 'lucide-react';
import custom from '../data/customIcons.json';

// Must match backend/admin/_icons.php
const LUCIDE = {
  Zap, Bolt, Sun, SunMedium, Server, UtilityPole, Cable, Plug, PlugZap, Power, Battery, BatteryCharging,
  Lightbulb, CircuitBoard, Cpu, Gauge, Activity, Settings, Cog, Wrench, Hammer, HardHat, Construction, Ruler,
  PenTool, ClipboardList, FileCheck, Truck, Container, Factory, Warehouse, Building, Building2, House, Landmark,
  Database, Network, LayoutGrid, Layers, ShieldCheck, Shield, BadgeCheck, CircleCheck, Award, Medal, Star, Clock,
  Timer, Calendar, Users, Handshake, Headset, Pointer, Target, TrendingUp, Rocket, Leaf, Wind, Recycle, Droplets,
  Flame, Thermometer, Globe, MapPin, Phone, Mail, Briefcase, Radio,
};

/** Renders a design icon (Nepl*) or a lucide icon by name. */
export default function Icon({ name, size = 24, className = '', strokeWidth = 2, ...rest }) {
  const c = custom[name];
  if (c) {
    return (
      <svg
        width={size} height={size} viewBox="0 0 24 24" className={className} aria-hidden="true"
        fill={c.fill ? 'currentColor' : 'none'} stroke={c.fill ? 'none' : 'currentColor'}
        strokeWidth={strokeWidth} strokeLinecap="round" strokeLinejoin="round"
        dangerouslySetInnerHTML={{ __html: c.svg }} {...rest}
      />
    );
  }
  const L = LUCIDE[name] || Zap;
  return <L size={size} className={className} strokeWidth={strokeWidth} aria-hidden="true" {...rest} />;
}
